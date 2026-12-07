# Naj£€uszki.com — przygotowanie WooCommerce bez zakupu usług

## Stan na 7 grudnia 2026

- Obecna strona statyczna pozostaje na GitHub Pages i nie została zmieniona.
- Dodano katalog `woocommerce-theme/najeuszki-store/` z początkowym motywem WordPress/WooCommerce.
- Motyw nie jest jeszcze zainstalowany na serwerze i nie uruchamia sprzedaży.
- Nie zakupiono domeny, hostingu, dostawcy, wtyczek ani operatora płatności.
- Domena docelowa: `naj-euszki.com` — dostępność wymaga potwierdzenia u rejestratora.

## Co zawiera motyw

- `style.css` — czarno-złota stylistyka marki i deklaracja motywu.
- `functions.php` — wsparcie WooCommerce, logo, menu i koszyk.
- `header.php`, `footer.php` — wspólny nagłówek i stopka.
- `archive-product.php`, `single-product.php` — szablony listy produktów i produktu.
- `index.php` — podstawowy szablon treści.

To wersja startowa. Przed publicznym uruchomieniem trzeba ją przetestować na rzeczywistej instalacji WordPress i WooCommerce, dopracować responsywność, stronę główną, filtry, wyszukiwanie i wszystkie ścieżki zakupowe.

## Wymagania hostingu

Wybierz hosting z:
- PHP 8.2 lub nowszym, zgodnym z aktualnym WordPress/WooCommerce;
- MySQL 8.0+ lub MariaDB 10.6+;
- HTTPS/SSL;
- codziennymi kopiami plików i bazy danych;
- możliwością przywrócenia kopii;
- SSH/SFTP i dostępem do bazy danych;
- zasobami odpowiednimi do WooCommerce (docelowo co najmniej 2 CPU i 2–4 GB RAM).

Nie wybieraj najtańszego planu tylko na podstawie ceny pierwszego roku. Sprawdź cenę odnowienia, limity CPU/RAM, backup, SSL, pocztę i wsparcie.

## Późniejsze podłączenie domeny naj-euszki.com

1. Sprawdź dostępność domeny .com u rejestratora. Nie kupuj, dopóki nazwa, cena rejestracji i cena odnowienia nie będą potwierdzone.
2. Kup hosting WordPress/WooCommerce dopiero po zatwierdzeniu budżetu.
3. Zainstaluj WordPress na hostingu i włącz SSL.
4. W panelu hostingu dodaj domenę `naj-euszki.com` jako domenę główną witryny.
5. U rejestratora ustaw serwery DNS wskazane przez hosting albo rekordy A/AAAA/CNAME dokładnie według instrukcji hostingu. Nie kopiuj przykładowych adresów IP z poradników.
6. Poczekaj na propagację DNS, wystaw certyfikat SSL i wymuś HTTPS.
7. W WordPress > Ustawienia > Ogólne ustaw oba adresy witryny na `https://naj-euszki.com`.
8. W WordPress > Wygląd > Motywy > Dodaj nowy > Wyślij motyw wgraj ZIP motywu (po spakowaniu folderu `najeuszki-store`), aktywuj go i skonfiguruj logo oraz menu.
9. Zainstaluj WooCommerce, ustaw kraj sklepu, walutę PLN, strefy wysyłki i stawki podatkowe dopiero po potwierdzeniu sposobu rozliczeń.
10. Zainstaluj i skonfiguruj operatora płatności dopiero po weryfikacji firmy i podpisaniu umowy.
11. Przetestuj zakup, e-maile, anulowanie, zwrot, reklamację, dostawę do Polski i wybranych krajów UE.

## Ważne dla VAT i sprzedaży UE

Zwolnienie z VAT w Polsce nie znosi automatycznie obowiązków VAT-UE. Przed zamówieniem usług lub towarów od dostawcy z UE i przed sprzedażą transgraniczną ustal z księgowym:
- rejestrację VAT-UE i rozliczenie importu usług;
- miejsce rozpoczęcia transportu towaru i sposób dokumentowania dostaw;
- czy i kiedy stosować WSTO/OSS;
- czy dostawca sprzedaje towar firmie, czy realizuje łańcuchową transakcję;
- kto jest importerem i kto odpowiada za ewentualne należności.

Nie ustawiaj stawki 0% ani zwolnienia automatycznie w WooCommerce bez potwierdzenia księgowego.

## Dostawca i autentyczność

Przed opłaceniem abonamentu dostawcy uzyskaj pisemne potwierdzenie:
- autentyczności i legalnego źródła produktów markowych;
- prawa do używania zdjęć i opisów produktów;
- krajów magazynowania i wysyłki;
- kosztów i czasu dostawy do każdego kraju;
- neutralnego opakowania i braku dokumentów z ceną hurtową;
- procesu zwrotów, reklamacji i braków magazynowych;
- częstotliwości aktualizacji feedu/API;
- faktur i dokumentów podatkowych.

## Bezpieczeństwo i prywatność

Nie przechowuj danych kart płatniczych na stronie. Korzystaj z operatora płatności. Włącz 2FA dla administratorów, aktualizacje, kopie zapasowe, ochronę antyspamową i ogranicz liczbę kont z uprawnieniami administratora. Przygotuj politykę prywatności, cookies, regulamin, informacje o sprzedawcy, dostawie, zwrotach i reklamacjach przed uruchomieniem sprzedaży.

## Co pozostaje do zrobienia

- [ ] Potwierdzić dostępność i kupić domenę po zgodzie właściciela.
- [ ] Wybrać hosting i zatwierdzić cenę odnowienia.
- [ ] Zainstalować WordPress i WooCommerce.
- [ ] Przenieść i dopracować obecny projekt wizualny do motywu.
- [ ] Uzupełnić prawdziwy katalog produktów od zweryfikowanego dostawcy.
- [ ] Potwierdzić VAT-UE/OSS i model łańcucha dostaw z księgowym.
- [ ] Skonfigurować płatności, wysyłkę, regulamin i zwroty.
- [ ] Wykonać testy i dopiero wtedy otworzyć sklep.
