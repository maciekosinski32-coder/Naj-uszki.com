import assert from "node:assert/strict";
import { readFile } from "node:fs/promises";
import vm from "node:vm";

const html = await readFile(new URL("../index.html", import.meta.url), "utf8");

assert.match(html, /Zamówienie demonstracyjne nie wymaga danych kontaktowych ani adresowych/);
assert.match(html, /Oddzielny formularz konta może przekazywać e-mail i hasło do Supabase po skonfigurowaniu tej usługi/);

const orderFormStart = html.indexOf('<form id="orderForm">');
const orderFormEnd = html.indexOf("</form>", orderFormStart);
assert.ok(orderFormStart >= 0 && orderFormEnd > orderFormStart, "Demo order form must exist");
const orderForm = html.slice(orderFormStart, orderFormEnd);
assert.doesNotMatch(orderForm, /type=["'](?:email|tel)["']/i, "Demo order form must not request contact details");
assert.doesNotMatch(orderForm, /name=["'](?:customer|email|phone|address)/i, "Demo order form must not collect customer fields");

assert.match(html, /Logowanie i profil nie są aktywne/);
assert.doesNotMatch(html, /Profil i historia zamówień w tej wersji są przechowywane lokalnie/);
for (const id of [
  "orderName", "orderEmail", "orderPhone", "orderStreet", "orderZip",
  "orderCity", "orderNotes", "profileName", "profilePhone", "profileStreet",
  "profileZip", "profileCity", "saveProfile",
]) {
  assert.ok(
    !html.includes('id="' + id + '"') && !html.includes("id='" + id + "'"),
    "Demo must not collect personal field: " + id,
  );
}
assert.doesNotMatch(html, /customer\s*:/, "New demo orders must not persist customer details");
assert.doesNotMatch(html, /localStorage\.setItem\(['"]naj-profile['"]/, "Demo must not persist personal profile data");
assert.match(html, /localStorage\.removeItem\(['"]naj-profile['"]\)/, "Legacy local profile data must be removed");

// Execute the actual browser-side sanitizer against mocked localStorage.
// This catches regressions in behavior that a source-text-only assertion would miss.
const sanitizerStart = html.indexOf("function getDemoOrders(){");
const sanitizerEnd = html.indexOf("\nfunction renderAdminStats()", sanitizerStart);
assert.ok(sanitizerStart >= 0 && sanitizerEnd > sanitizerStart, "Demo-order sanitizer must exist");
const sanitizerSource = html.slice(sanitizerStart, sanitizerEnd).trim();

function createStorage(initialValue) {
  return {
    value: initialValue,
    writes: 0,
    getItem(key) {
      assert.equal(key, "naj-demo-orders");
      return this.value;
    },
    setItem(key, value) {
      assert.equal(key, "naj-demo-orders");
      this.value = value;
      this.writes += 1;
    },
  };
}

const legacyOrders = [
  {
    number: "DEMO-OLD",
    items: "Bluza (L)",
    total: "100,00 zł",
    customer: { name: "Legacy User", email: "legacy@example.invalid", phone: "000000000" },
  },
  { number: "DEMO-CLEAN", items: "Buty (42)", total: "200,00 zł" },
  null,
  "invalid-row",
];

const storage = createStorage(JSON.stringify(legacyOrders));
const getDemoOrders = vm.runInNewContext("(" + sanitizerSource + ")", { localStorage: storage });
const cleanedOrders = JSON.parse(JSON.stringify(getDemoOrders()));

assert.deepEqual(cleanedOrders, [
  { number: "DEMO-OLD", items: "Bluza (L)", total: "100,00 zł" },
  { number: "DEMO-CLEAN", items: "Buty (42)", total: "200,00 zł" },
]);
assert.deepEqual(JSON.parse(storage.value), cleanedOrders, "Sanitized legacy orders must be persisted");
assert.equal(storage.writes, 1, "Legacy PII must trigger exactly one cleanup write");
assert.ok(
  !storage.value.includes("legacy@example.invalid") && !storage.value.includes("Legacy User"),
  "Legacy customer data must be absent after cleanup",
);

// Invalid JSON and non-array storage must fail closed without throwing.
for (const invalidValue of ["{not-json", JSON.stringify({ customer: { email: "x@example.invalid" } })]) {
  const invalidStorage = createStorage(invalidValue);
  const readOrders = vm.runInNewContext("(" + sanitizerSource + ")", { localStorage: invalidStorage });
  assert.deepEqual(JSON.parse(JSON.stringify(readOrders())), []);
}

console.log("Demo order privacy QA: static checks and runtime sanitization passed.");


// Regression guard: catalog-originated values are always escaped before HTML
// interpolation, and image sources must resolve to HTTPS URLs only.
assert.match(html, /function safeHttpsUrl\(value\)/);
assert.match(html, /url\.protocol!==["']https:/);
assert.match(html, /src="\$\{escapeHtml\(safeHttpsUrl\(p\.image\)\)\}"/);
assert.match(html, /alt="\$\{escapeHtml\(p\.name\.pl\)\}"/);
assert.match(html, /<h3>\$\{escapeHtml\(p\.name\[lang\]\|\|p\.name\.pl\)\}<\/h3>/);
assert.match(html, /<p>\$\{escapeHtml\(p\.desc\[lang\]\|\|p\.desc\.pl\)\}<\/p>/);
assert.match(html, /Rozmiar: \$\{escapeHtml\(item\.size\|\|"nie wybrano"\)\}/);


// Spreadsheet export guard: localStorage values are untrusted and must not
// become executable formulas when the demo CSV is opened in an office suite.
assert.match(html, /function safeCsvCell\(value\)/);
assert.equal((html.match(/safeCsvCell\(v\)\.replace/g) || []).length, 2);

const csvCellStart = html.indexOf("function safeCsvCell(value){");
const csvCellEnd = html.indexOf("\n}", csvCellStart) + 2;
assert.ok(csvCellStart >= 0 && csvCellEnd > csvCellStart, "CSV cell sanitizer must exist");
const csvCellSource = html.slice(csvCellStart, csvCellEnd);
const safeCsvCell = vm.runInNewContext("(" + csvCellSource + ")", {});
assert.equal(safeCsvCell('=HYPERLINK("https://evil.invalid")'), '\'=HYPERLINK("https://evil.invalid")');
assert.equal(safeCsvCell("  +1+1"), "'  +1+1");
assert.equal(safeCsvCell("@SUM(A1:A2)"), "'@SUM(A1:A2)");
assert.equal(safeCsvCell("ordinary text"), "ordinary text");
assert.equal(safeCsvCell("123.45"), "123.45");


// Evaluate the real storefront helpers against hostile browser-local values.
const helperStart = html.indexOf("function escapeHtml(value)");
const helperEnd = html.indexOf("function renderDemoOrders()", helperStart);
assert.ok(helperStart >= 0 && helperEnd > helperStart, "Storefront security helpers must exist");
const helperSource = html.slice(helperStart, helperEnd);
const helperContext = vm.runInNewContext(
  helperSource + "\n({ escapeHtml, safeCsvCell, safeHttpsUrl, safeStockValue })",
  {
    URL,
    window: { location: { href: "https://naj-uszki.example/" } },
    localStorage: {
      getItem(key) {
        return key === "naj-stock-2" ? '7" autofocus onfocus="alert(1)' : null;
      },
    },
  },
);
assert.equal(
  helperContext.escapeHtml('<img src=x onerror="alert(1)">'),
  '&lt;img src=x onerror=&quot;alert(1)&quot;&gt;',
);
assert.equal(helperContext.safeHttpsUrl("https://cdn.example/image.jpg"), "https://cdn.example/image.jpg");
for (const unsafeUrl of [
  "javascript:alert(1)",
  "data:text/html,<script>alert(1)</script>",
  "http://cdn.example/image.jpg",
  "https://user:pass@cdn.example/image.jpg",
]) {
  assert.equal(helperContext.safeHttpsUrl(unsafeUrl), "", "unsafe image URL must be rejected");
}
assert.equal(helperContext.safeStockValue(2), "7", "tampered localStorage is reduced to a numeric attribute value");
assert.equal(helperContext.safeStockValue(3), "5", "missing stock defaults safely");
assert.equal(helperContext.safeCsvCell(" =HYPERLINK(\"https://evil.example\")").startsWith("'"), true);
assert.equal(helperContext.safeCsvCell("\t=1+1").startsWith("'"), true);
assert.equal(helperContext.safeCsvCell("ordinary product").startsWith("'"), false);
// data-stock is the product ID; the editable value must come only from the sanitized helper.
assert.equal((html.match(/data-stock="\$\{p\.id\}" value="\$\{safeStockValue\(p\.id\)\}"/g) || []).length, 2);
assert.doesNotMatch(html, /value="\$\{localStorage\.getItem\('naj-stock-'/);
