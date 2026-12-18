from __future__ import annotations

import csv
import tempfile
import unittest
from pathlib import Path

from scripts.validate_static_site import validate_site


BASE_URL = "https://maciekosinski32-coder.github.io/Naj-uszki.com/"


def write_page(path: Path, *, product: bool = False) -> None:
    path.parent.mkdir(parents=True, exist_ok=True)
    if product:
        name = path.parent.name.replace("-", " ").title()
        canonical = BASE_URL + f"produkty/{path.parent.name}/"
        json_ld = (
            '{"@context":"https://schema.org","@type":"Product",'
            f'"name":"{name}","description":"Product guide description", "url":"{canonical}"'
            "}"
        )
    else:
        canonical = BASE_URL
        json_ld = (
            '{"@context":"https://schema.org","@type":"WebSite",'
            '"name":"Demo","url":"' + BASE_URL + '"}'
        )
    html = (
        "<!doctype html><html lang='pl'><head>"
        "<title>Demo page</title>"
        "<meta name='description' content='A sufficiently useful page description'>"
        f"<link rel='canonical' href='{canonical}'>"
        f"<script type='application/ld+json'>{json_ld}</script>"
        "</head><body><h1>Demo</h1></body></html>"
    )
    path.write_text(html, encoding="utf-8")


def write_sitemap(root: Path, urls: list[str]) -> None:
    locs = "".join(f"<url><loc>{url}</loc></url>" for url in urls)
    (root / "sitemap.xml").write_text(
        '<?xml version="1.0" encoding="UTF-8"?>'
        '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
        + locs + "</urlset>",
        encoding="utf-8",
    )


class ValidateStaticSiteTests(unittest.TestCase):
    def create_fixture(self, root: Path, *, published_placeholder: bool = False) -> None:
        write_page(root / "index.html")
        product = root / "produkty" / "demo-product" / "index.html"
        write_page(product, product=True)
        write_sitemap(root, [BASE_URL, BASE_URL + "produkty/demo-product/"])
        with (root / "import-produktow-woocommerce.csv").open("w", encoding="utf-8", newline="") as handle:
            writer = csv.DictWriter(
                handle,
                fieldnames=["SKU", "Name", "Published", "Visibility in catalog"],
            )
            writer.writeheader()
            writer.writerow({
                "SKU": "UZUPELNIJ-SKU",
                "Name": "UZUPELNIJ-NAZWE",
                "Published": "1" if published_placeholder else "0",
                "Visibility in catalog": "visible" if published_placeholder else "hidden",
            })

    def test_valid_static_pages_and_unpublished_template_pass(self) -> None:
        with tempfile.TemporaryDirectory() as temp:
            root = Path(temp)
            self.create_fixture(root)
            errors, summary = validate_site(root)
            self.assertEqual(errors, [])
            self.assertEqual(summary["product_pages"], 1)
            self.assertEqual(summary["sitemap_urls"], 2)
            self.assertEqual(summary["catalog_template_rows"], 1)

    def test_published_placeholder_product_is_blocked(self) -> None:
        with tempfile.TemporaryDirectory() as temp:
            root = Path(temp)
            self.create_fixture(root, published_placeholder=True)
            errors, _ = validate_site(root)
            self.assertTrue(any("placeholder product must remain unpublished and hidden" in item for item in errors))

    def test_sitemap_cannot_point_to_missing_product_page(self) -> None:
        with tempfile.TemporaryDirectory() as temp:
            root = Path(temp)
            write_page(root / "index.html")
            write_sitemap(root, [BASE_URL, BASE_URL + "produkty/missing-product/"])
            (root / "import-produktow-woocommerce.csv").write_text(
                "SKU,Name,Published,Visibility in catalog\n", encoding="utf-8"
            )
            errors, _ = validate_site(root)
            self.assertTrue(any("no matching local file" in item for item in errors))


if __name__ == "__main__":
    unittest.main()
