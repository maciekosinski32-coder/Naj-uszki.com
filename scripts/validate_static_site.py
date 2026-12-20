#!/usr/bin/env python3
"""Read-only validation for Naj-uszki.com static pages and WooCommerce import template."""
from __future__ import annotations

import csv
import json
import xml.etree.ElementTree as ET
from html.parser import HTMLParser
from pathlib import Path
from urllib.parse import urlsplit

ROOT = Path(__file__).resolve().parents[1]
BASE_URL = "https://maciekosinski32-coder.github.io/Naj-uszki.com/"
SITEMAP_NS = {"sm": "http://www.sitemaps.org/schemas/sitemap/0.9"}


class PageMetadataParser(HTMLParser):
    def __init__(self) -> None:
        super().__init__(convert_charrefs=True)
        self.titles: list[str] = []
        self.description: list[str] = []
        self.canonicals: list[str] = []
        self.json_ld: list[str] = []
        self._in_title = False
        self._in_json_ld = False
        self._title_parts: list[str] = []
        self._json_parts: list[str] = []

    def handle_starttag(self, tag: str, attrs: list[tuple[str, str | None]]) -> None:
        values = {key.lower(): (value or "") for key, value in attrs}
        if tag.lower() == "title":
            self._in_title = True
            self._title_parts = []
        elif tag.lower() == "meta" and values.get("name", "").lower() == "description":
            self.description.append(values.get("content", "").strip())
        elif tag.lower() == "link" and "canonical" in values.get("rel", "").lower().split():
            self.canonicals.append(values.get("href", "").strip())
        elif tag.lower() == "script" and values.get("type", "").lower() == "application/ld+json":
            self._in_json_ld = True
            self._json_parts = []

    def handle_data(self, data: str) -> None:
        if self._in_title:
            self._title_parts.append(data)
        if self._in_json_ld:
            self._json_parts.append(data)

    def handle_endtag(self, tag: str) -> None:
        if tag.lower() == "title" and self._in_title:
            self.titles.append("".join(self._title_parts).strip())
            self._in_title = False
        elif tag.lower() == "script" and self._in_json_ld:
            self.json_ld.append("".join(self._json_parts).strip())
            self._in_json_ld = False


def _read_page(root: Path, path: Path, errors: list[str], is_product: bool) -> None:
    try:
        content = path.read_text(encoding="utf-8")
    except (OSError, UnicodeError) as exc:
        errors.append(f"{path.relative_to(root)}: cannot read UTF-8 HTML ({exc})")
        return

    parser = PageMetadataParser()
    try:
        parser.feed(content)
        parser.close()
    except Exception as exc:
        errors.append(f"{path.relative_to(root)}: HTML parsing failed ({exc})")
        return

    label = path.relative_to(root).as_posix()
    if not any(parser.titles):
        errors.append(f"{label}: missing non-empty <title>")
    if not any(parser.description):
        errors.append(f"{label}: missing non-empty meta description")
    if not any(url.startswith("https://") for url in parser.canonicals):
        errors.append(f"{label}: missing HTTPS canonical URL")

    parsed_json: list[dict] = []
    for raw in parser.json_ld:
        try:
            data = json.loads(raw)
            if isinstance(data, dict):
                parsed_json.append(data)
        except json.JSONDecodeError as exc:
            errors.append(f"{label}: invalid JSON-LD ({exc.msg})")

    if is_product:
        products = [item for item in parsed_json if item.get("@type") == "Product"]
        if not products:
            errors.append(f"{label}: missing Product JSON-LD")
        else:
            product = products[0]
            for field in ("name", "description", "url"):
                if not str(product.get(field, "")).strip():
                    errors.append(f"{label}: Product JSON-LD missing {field}")
            if product.get("url") and parser.canonicals and product["url"] not in parser.canonicals:
                errors.append(f"{label}: Product JSON-LD URL differs from canonical")


def _validate_sitemap(root: Path, product_pages: list[Path], errors: list[str]) -> int:
    sitemap = root / "sitemap.xml"
    try:
        tree = ET.parse(sitemap)
    except (OSError, ET.ParseError) as exc:
        errors.append(f"sitemap.xml: cannot parse XML ({exc})")
        return 0

    locations = [
        node.text.strip()
        for node in tree.findall(".//sm:loc", SITEMAP_NS)
        if node.text and node.text.strip()
    ]
    if not locations:
        errors.append("sitemap.xml: contains no <loc> URLs")
        return 0
    if len(locations) != len(set(locations)):
        errors.append("sitemap.xml: contains duplicate URLs")

    base = urlsplit(BASE_URL)
    mapped_paths: set[str] = set()
    for url in locations:
        parsed = urlsplit(url)
        if parsed.scheme != "https" or parsed.netloc != base.netloc or not parsed.path.startswith(base.path):
            errors.append(f"sitemap.xml: URL is outside the configured HTTPS site base: {url}")
            continue
        relative = parsed.path[len(base.path):]
        if not relative:
            relative = "index.html"
        elif relative.endswith("/"):
            relative += "index.html"
        candidate = (root / relative).resolve()
        try:
            candidate.relative_to(root.resolve())
        except ValueError:
            errors.append(f"sitemap.xml: URL escapes repository root: {url}")
            continue
        if not candidate.is_file():
            errors.append(f"sitemap.xml: URL has no matching local file: {url}")
        if relative.startswith("produkty/") and relative.endswith("/index.html"):
            mapped_paths.add(relative)

    expected_products = {path.relative_to(root).as_posix() for path in product_pages}
    missing = sorted(expected_products - mapped_paths)
    extra = sorted(mapped_paths - expected_products)
    if missing:
        errors.append("sitemap.xml: product pages missing from sitemap: " + ", ".join(missing[:10]))
    if extra:
        errors.append("sitemap.xml: product URLs without product pages: " + ", ".join(extra[:10]))
    return len(locations)


def _validate_import_template(root: Path, errors: list[str]) -> int:
    path = root / "import-produktow-woocommerce.csv"
    required = {"SKU", "Name", "Published", "Visibility in catalog"}
    try:
        with path.open("r", encoding="utf-8-sig", newline="") as handle:
            reader = csv.DictReader(handle)
            headers = set(reader.fieldnames or [])
            missing = sorted(required - headers)
            if missing:
                errors.append("import-produktow-woocommerce.csv: missing columns: " + ", ".join(missing))
                return 0
            count = 0
            seen_skus: set[str] = set()
            for row_number, row in enumerate(reader, start=2):
                count += 1
                sku = (row.get("SKU") or "").strip()
                name = (row.get("Name") or "").strip()
                published = (row.get("Published") or "").strip()
                visibility = (row.get("Visibility in catalog") or "").strip().lower()
                if published not in {"0", "1"}:
                    errors.append(f"import-produktow-woocommerce.csv:{row_number}: Published must be 0 or 1")
                placeholder = "UZUPELNIJ" in (sku + " " + name).upper()
                if placeholder and (published == "1" or visibility in {"visible", "catalog", "search", "featured"}):
                    errors.append(
                        f"import-produktow-woocommerce.csv:{row_number}: placeholder product must remain unpublished and hidden"
                    )
                if published == "1" and (not sku or not name or placeholder):
                    errors.append(f"import-produktow-woocommerce.csv:{row_number}: published row has incomplete SKU/name")
                if sku and not placeholder:
                    if sku in seen_skus:
                        errors.append(f"import-produktow-woocommerce.csv:{row_number}: duplicate SKU {sku}")
                    seen_skus.add(sku)
            return count
    except (OSError, UnicodeError, csv.Error) as exc:
        errors.append(f"import-produktow-woocommerce.csv: cannot read CSV ({exc})")
        return 0


def validate_site(root: Path = ROOT) -> tuple[list[str], dict[str, int]]:
    errors: list[str] = []
    root = root.resolve()
    root_page = root / "index.html"
    if not root_page.is_file():
        errors.append("index.html: missing homepage")
    else:
        _read_page(root, root_page, errors, is_product=False)

    product_pages = sorted((root / "produkty").glob("*/index.html")) if (root / "produkty").is_dir() else []
    if not product_pages:
        errors.append("produkty/: no product guide pages found")
    for page in product_pages:
        _read_page(root, page, errors, is_product=True)

    sitemap_count = _validate_sitemap(root, product_pages, errors)
    catalog_rows = _validate_import_template(root, errors)
    return errors, {
        "product_pages": len(product_pages),
        "sitemap_urls": sitemap_count,
        "catalog_template_rows": catalog_rows,
    }


def main() -> int:
    errors, summary = validate_site()
    print("Naj-uszki.com static quality check")
    for key, value in summary.items():
        print(f"- {key}: {value}")
    if errors:
        print(f"\nFAILED: {len(errors)} issue(s)")
        for error in errors:
            print(f"ERROR: {error}")
        return 1
    print("\nPASS: metadata, Product JSON-LD, sitemap routes and unpublished import template are consistent.")
    print("NOTE: this does not verify WordPress runtime, checkout, payments, suppliers, product authenticity or legal compliance.")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
