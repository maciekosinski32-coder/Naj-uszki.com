import assert from "node:assert/strict";
import { readFile } from "node:fs/promises";

const html = await readFile(new URL("../index.html", import.meta.url), "utf8");
assert.match(html, /Ten demonstrator nie zbiera danych osobowych/);
for (const id of ["orderName", "orderEmail", "orderPhone", "orderStreet", "orderZip", "orderCity", "orderNotes"]) {
  assert.ok(!html.includes('id="' + id + '"') && !html.includes("id='" + id + "'"), "Demo must not collect personal field: " + id);
}
assert.doesNotMatch(html, /customer\s*:/, "Demo orders must not persist customer details");
assert.match(html, /function getDemoOrders\(\)[\s\S]*Object\.hasOwn\(o,'customer'\)/, "Legacy local demo records must be sanitized");
console.log("Demo order privacy QA: all checks passed.");
