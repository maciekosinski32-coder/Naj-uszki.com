# Naj£€uszki.com — checklista uruchomienia sklepu

Dokument roboczy. Sklep nie jest jeszcze gotowy do przyjmowania prawdziwych zamówień. Nie traktuj tej checklisty jako porady prawnej ani podatkowej.

## 1. Dostawca i oryginalność produktów

Przed podpisaniem umowy lub opłaceniem abonamentu uzyskaj od dostawcy na piśmie:

- [ ] Pełne dane firmy, adres siedziby i numer VAT.
- [ ] Dokumenty potwierdzające legalne pochodzenie i autentyczność każdej oferowanej marki.
- [ ] Potwierdzenie prawa do sprzedaży hurtowej i wysyłki do klientów końcowych.
- [ ] Informację, z jakiego kraju wysyłany jest każdy produkt.
- [ ] Cennik wysyłki do Polski i krajów UE, terminy i numery śledzenia.
- [ ] Zasady zwrotów, reklamacji, braków magazynowych i uszkodzonych przesyłek.
- [ ] Potwierdzenie neutralnego opakowania, jeśli jest wymagane.
- [ ] Dostęp do aktualnego feedu CSV/API i częstotliwość aktualizacji stanów oraz cen.
- [ ] Zgodę na używanie zdjęć, opisów, nazw marek i znaków towarowych.
- [ ] Przykładową fakturę i opis sposobu rozliczania transakcji.

**Nie publikuj markowych produktów, dopóki autentyczność i prawo do ich odsprzedaży nie zostaną potwierdzone.** Nie wystawiaj podróbek ani produktów o niepewnym pochodzeniu.

## 2. Podatki i sprzedaż w UE

Przed pierwszą sprzedażą skonsultuj z księgowym konkretny model transakcji:

- [ ] Czy i kiedy potrzebna jest rejestracja VAT-UE, także przy zakupie usług lub towarów od dostawcy z innego państwa.
- [ ] Jak rozliczać sprzedaż konsumentom w innych krajach UE, w tym WSTO i ewentualny OSS.
- [ ] Kto jest sprzedawcą na fakturze dla klienta i kto odpowiada za VAT w łańcuchu dostawy.
- [ ] Czy towar jest wysyłany z Polski, innego kraju UE czy spoza UE.
- [ ] Kto jest importerem i kto ponosi ewentualne cła, VAT importowy oraz opłaty przewoźnika.
- [ ] Jak dokumentować zakup od dostawcy i sprzedaż klientowi w wybranym modelu dropshippingu.

Samo uzyskanie numeru VAT-UE nie oznacza automatycznie rezygnacji ze zwolnienia z VAT w Polsce, ale może powodować dodatkowe obowiązki. Ustal to z księgowym dla konkretnego modelu.

## 3. Sklep, płatności i dostawa

- [ ] Hosting z obsługą WordPressa, aktualnym PHP, SSL i kopiami zapasowymi.
- [ ] Instalacja WordPressa i WooCommerce.
- [ ] Wgranie motywu znajdującego się w `woocommerce-theme/najeuszki-store/`.
- [ ] Ustawienie waluty, stref podatkowych i krajów sprzedaży po konsultacji z księgowym.
- [ ] Konfiguracja metod płatności i test płatności w trybie testowym.
- [ ] Konfiguracja metod wysyłki, stawek i terminów dla każdego kraju.
- [ ] Synchronizacja stanów magazynowych i cen z dostawcą po sprawdzeniu feedu/API.
- [ ] Test zamówienia od początku do końca, w tym anulowania i zwrotu.
- [ ] Test sklepu na telefonie, komputerze i w popularnych przeglądarkach.

## 4. Dokumenty i obowiązki wobec klientów

Przed uruchomieniem przygotuj i zweryfikuj prawnie:

- [ ] Regulamin sklepu i dane sprzedawcy.
- [ ] Politykę prywatności oraz informacje o przetwarzaniu danych.
- [ ] Politykę cookies i mechanizm zgód, jeśli jest wymagany.
- [ ] Informacje o prawie odstąpienia od umowy, formularz odstąpienia i procedurę zwrotów.
- [ ] Zasady reklamacji i dane kontaktowe.
- [ ] Koszty, metody i terminy dostawy dla każdego kraju.
- [ ] Informacje o bezpieczeństwie produktów i wymagane oznaczenia.
- [ ] Obowiązki dotyczące opakowań i EPR w krajach dostawy.

Nie kopiuj regulaminu z innego sklepu bez dopasowania go do faktycznego modelu sprzedaży i krajów dostawy.

## 5. Test przed startem

- [ ] Złóż testowe zamówienie bez pobierania prawdziwej płatności.
- [ ] Sprawdź e-maile do klienta i administratora.
- [ ] Sprawdź ceny, warianty, rozmiary i stany.
- [ ] Sprawdź, czy koszyk nie pozwala zamówić niedostępnego towaru.
- [ ] Sprawdź zwroty, anulowania i reklamacje.
- [ ] Potwierdź, że dostawca realizuje zamówienia w deklarowanych krajach.
- [ ] Dopiero po zaliczeniu testów włącz prawdziwe płatności i sprzedaż.

## 6. Co jest już przygotowane

- Motyw WooCommerce w katalogu `woocommerce-theme/najeuszki-store/`.
- Instrukcja wdrożenia: `WDROZENIE-WOOCOMMERCE.md`.
- Szablon importu produktów: `import-produktow-woocommerce.csv`.

## 7. Co nadal blokuje start

- Brak zakupionej i podłączonej domeny.
- Brak hostingu i instalacji WordPress/WooCommerce na serwerze.
- Brak zatwierdzonego dostawcy i potwierdzenia autentyczności asortymentu.
- Brak skonfigurowanych płatności, wysyłek i synchronizacji magazynu.
- Brak zweryfikowanych dokumentów prawnych i podatkowych.
- Brak testu procesu realizacji zamówienia.

**Zasada:** do czasu zamknięcia powyższych punktów sklep pozostaje wersją demonstracyjną/przygotowawczą i nie powinien przyjmować opłacanych zamówień.
