# Naj-uszki — Workbench v3.1: profil e-commerce

**Status:** specyfikacja/adopcja planowana; nie oznacza automatyzacji produkcyjnych zamówień ani płatności.  
**Kanoniczna architektura:** [Astra-Inspired Workbench v3.1](https://github.com/maciekosinski32-coder/MigOsaWeb/blob/docs/workbench-v3-2026-12-15/docs/AI_PRODUCT_STUDIO/ASTRA_INSPIRED_WORKBENCH_V3.md)

## Cel

Wykorzystać wspólny rdzeń do poprawy jakości katalogu, weryfikacji dostawców, świeżości cen i stanów, obsługi treści oraz kontroli ryzyka e-commerce.

## Niezmienniki sklepu

1. Każda informacja o cenie, dostępności, dostawcy, składzie i cechach produktu ma źródło oraz datę weryfikacji.
2. Brak odpowiedzi dostawcy nie jest dowodem autentyczności ani dostępności.
3. Nie publikujemy niepotwierdzonych twierdzeń o oryginalności, pochodzeniu, materiale lub parametrach produktu.
4. Dane klienta są minimalizowane; dane demonstracyjne nie mogą być mieszane z prawdziwymi zamówieniami.
5. Import katalogu i masowe zmiany cen/stanów odbywają się w trybie preview z raportem różnic i rollbackiem.
6. Złożenie zamówienia, pobranie płatności, wysyłka lub zmiana danych klienta wymagają właściwego, jawnego procesu autoryzacji.

## Mapowanie modułów Workbench

### Causal Replay Fabric
Rejestrować ścieżkę: źródło dostawcy → weryfikacja → rekord produktu → import → zmiana ceny/stanu → publikacja → zamówienie → obsługa/zwrot. Replay powinien rozróżniać dane dostępne w momencie decyzji od późniejszych aktualizacji.

### Proof-Carrying ChangeSets
Dla zmian katalogu lub kodu dołączać:
- listę zmienionych produktów i pola;
- źródła i timestampy danych;
- walidację SKU, URL, ceny, waluty i stanu;
- wykryte duplikaty oraz brakujące zdjęcia/opisy;
- sprawdzenie twierdzeń marketingowych;
- preview przed publikacją i instrukcję rollbacku.

### Uncertainty Budget Router
Priorytetyzować sprawdzenia według ryzyka: brak potwierdzenia dostawcy, niezgodność SKU, nietypowa cena, stary stan magazynowy, brak dowodu autentyczności, niespójny opis lub zdjęcie.

### Counterfactual Scenario Lab
Symulować wpływ zmiany ceny, kosztu dostawy, marży, dostępności i kampanii na KPI. Dane syntetyczne i prognozy muszą być oznaczone; symulacja nie publikuje zmian i nie wykonuje transakcji.

### Cross-Domain Pattern Compiler
Przenosić ogólne wzorce audytu, wersjonowania, deduplikacji, świeżości i rollbacku. Nie przenosić danych klientów, historii zamówień ani reguł cenowych do innych domen.

## Mierniki

- udział produktów z aktualnym źródłem i potwierdzoną dostępnością;
- pokrycie dowodami istotnych twierdzeń produktowych;
- liczba wykrytych konfliktów SKU/ceny/stock;
- błędy importu i rollbacki;
- czas od weryfikacji dostawcy do ponownej kontroli;
- poprawność i kompletność katalogu;
- koszt obsługi oraz konwersja, raportowane osobno.

## Kolejność wdrażania

- **P0:** schemat dowodu produktu i freshness timestamp.
- **P1:** preview/diff dla importów i zmian masowych.
- **P2:** rejestr zdarzeń dostawca-katalog-zmiana.
- **P3:** scenariusze marżowe offline.
- **P4:** kontrolowany wzorzec ponownej weryfikacji dostawcy.

## Kryteria akceptacji

- brak publikacji niezweryfikowanych twierdzeń;
- każda zmiana katalogu ma preview i możliwość cofnięcia;
- brak automatycznych działań transakcyjnych bez autoryzacji;
- brak danych klienta w demonstratorach i logach ogólnych;
- historyczne ceny i stany mają znacznik czasu oraz źródło.


## Wspólny Workbench runtime — doprecyzowanie integracji

To profil adopcji, a nie deklaracja, że sklep jest już podłączony do runtime Workbench.

- Dane dostawcy, SKU, ceny, dostępności, autentyczności i opisów powinny mieć osobne Evidence references ze źródłem i czasem weryfikacji.
- Masowa zmiana katalogu wymaga Proof Bundle z diffem, testami walidacji, preview i dowodem przetestowanego rollbacku.
- Łańcuch ReplayEvent powinien chronić historię zmian katalogu i źródeł; head hash zapisujemy poza zwykłym katalogiem produktów.
- Mission Ledger może koordynować batchowe importy i re-weryfikację dostawców, lecz finalny zapis rewizji musi być atomowy w magazynie transakcyjnym.
- Scenariusze marżowe nie publikują cen i nie wykonują operacji zamówień/płatności. Dane klientów pozostają poza transferem wzorców.

### Bramka wdrożenia
Najpierw shadow import z raportem różnic i bez publikacji. Potem audyt pochodzenia produktów i próbny rollback. Zewnętrzne działania handlowe pozostają draft-first i wymagają autoryzacji.
