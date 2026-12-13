import assert from "node:assert/strict";
import { readFile } from "node:fs/promises";

const html = await readFile(new URL("../index.html", import.meta.url), "utf8");
assert.match(html, /Ten demonstrator nie zbiera danych osobowych/);
assert.match(html, /Logowanie i profil nie są aktywne/);
assert.doesNotMatch(html, /Profil i historia zamówień w tej wersji są przechowywane lokalnie/);
for (const id of ["orderName", "orderEmail", "orderPhone", "orderStreet", "orderZip", "orderCity", "orderNotes", "profileName", "profilePhone", "profileStreet", "profileZip", "profileCity", "saveProfile"]) {
  assert.ok(!html.includes('id="' + id + '"') && !html.includes("id='" + id + "'"), "Demo must not collect personal field: " + id);
}
assert.doesNotMatch(html, /customer\s*:/, "Demo orders must not persist customer details");
assert.doesNotMatch(html, /localStorage\.setItem\(['"]naj-profile['"]/, "Demo must not persist personal profile data");
assert.match(html, /localStorage\.removeItem\(['"]naj-profile['"]\)/, "Legacy local profile data must be removed");
assert.match(html, /function getDemoOrders\(\)[\s\S]*Object\.hasOwn\(o,'customer'\)/, "Legacy local demo records must be sanitized");
console.log("Demo order privacy QA: all checks passed.");
