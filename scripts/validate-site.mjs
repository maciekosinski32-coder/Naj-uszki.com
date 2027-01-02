import { readFile } from "node:fs/promises";

const file = new URL("../index.html", import.meta.url);
const html = await readFile(file, "utf8");
const failures = [];
const checks = [];

function check(name, condition, detail = "") {
  if (condition) {
    checks.push(name);
    console.log(`PASS ${name}`);
  } else {
    failures.push({ name, detail });
    console.error(`FAIL ${name}${detail ? `: ${detail}` : ""}`);
  }
}

const one = (pattern) => [...html.matchAll(pattern)];
const titleMatches = one(/<title\b[^>]*>([\s\S]*?)<\/title>/gi);
const descriptionMatches = one(/<meta\b(?=[^>]*\bname=["']description["'])(?=[^>]*\bcontent=["']([^"']*)["'])[^>]*>/gi);
const canonicalMatches = one(/<link\b(?=[^>]*\brel=["']canonical["'])(?=[^>]*\bhref=["']([^"']*)["'])[^>]*>/gi);
const viewportMatches = one(/<meta\b(?=[^>]*\bname=["']viewport["'])[^>]*>/gi);
const robotsMatches = one(/<meta\b(?=[^>]*\bname=["']robots["'])(?=[^>]*\bcontent=["']([^"']*)["'])[^>]*>/gi);

check("HTML document declares Polish language", /<html\b[^>]*\blang=["']pl["']/i.test(html));
check("exactly one non-empty title", titleMatches.length === 1 && titleMatches[0][1].trim().length > 0);
check("exactly one non-empty meta description", descriptionMatches.length === 1 && Boolean(descriptionMatches[0][1]?.trim()));
check("exactly one canonical URL", canonicalMatches.length === 1 && /^https:\/\//i.test(canonicalMatches[0][1] || ""));
check("responsive viewport metadata exists", viewportMatches.length === 1);
check("indexing directive exists", robotsMatches.length === 1 && /index/i.test(robotsMatches[0][1] || ""));

// Remove executable/template content before scanning markup attributes. IDs that
// are generated from JavaScript templates are not static DOM IDs.
const markup = html
  .replace(/<!--[\s\S]*?-->/g, "")
  .replace(/<script\b[^>]*>[\s\S]*?<\/script>/gi, "")
  .replace(/<style\b[^>]*>[\s\S]*?<\/style>/gi, "");

const imageTags = [...markup.matchAll(/<img\b[^>]*>/gi)].map(match => match[0]);
const missingAlt = imageTags.filter(tag => !/\balt\s*=/i.test(tag));
check("all images provide an alt attribute", missingAlt.length === 0, `${missingAlt.length} of ${imageTags.length} images missing alt`);

const ids = [...markup.matchAll(/\bid\s*=\s*(["'])(.*?)\1/gi)]
  .map(match => match[2])
  .filter(id => id && !id.includes("${") && !id.includes("{{"));
const duplicates = [...new Set(ids.filter((id, index) => ids.indexOf(id) !== index))];
check("static element IDs are unique", duplicates.length === 0, duplicates.join(", "));

const idSet = new Set(ids);
const anchors = [...markup.matchAll(/\bhref\s*=\s*(["'])#([^"']+)\1/gi)]
  .map(match => match[2])
  .filter(id => !id.includes("${") && !id.includes("{{"));
const brokenAnchors = [...new Set(anchors.filter(id => !idSet.has(id)))];
check("internal anchor targets exist", brokenAnchors.length === 0, brokenAnchors.join(", "));

const jsonLdBlocks = [...html.matchAll(/<script\b(?=[^>]*\btype=["']application\/ld\+json["'])[^>]*>([\s\S]*?)<\/script>/gi)];
let invalidJsonLd = 0;
for (const block of jsonLdBlocks) {
  try {
    JSON.parse(block[1]);
  } catch {
    invalidJsonLd += 1;
  }
}
check("JSON-LD structured data is valid JSON", jsonLdBlocks.length > 0 && invalidJsonLd === 0);

console.log(`\nSite validation: ${checks.length} passed, ${failures.length} failed.`);
if (failures.length) process.exitCode = 1;
