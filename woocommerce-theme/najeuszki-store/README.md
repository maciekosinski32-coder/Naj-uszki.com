# Motyw Naj£€uszki Store

Motyw startowy WordPress + WooCommerce. Nie zawiera produktów ani integracji dostawcy. Nie uruchamia płatności.

## Instalacja
1. Spakuj folder `najeuszki-store` do pliku ZIP.
2. WordPress → Wygląd → Motywy → Dodaj nowy → Wyślij motyw.
3. Zainstaluj i aktywuj WooCommerce.
4. Aktywuj motyw Naj£€uszki Store.
5. Ustaw logo i menu w Wygląd → Dostosuj / Edytor witryny zależnie od wersji WordPress.
6. W WooCommerce utwórz strony sklepu, koszyka, zamówienia i moje konto.

## Kategorie
Motyw tworzy podstawowe kategorie produktów: Ubrania, Buty, Akcesoria (jeśli WooCommerce i taksonomia produktów są aktywne).

## Ważne
Przed uruchomieniem sprzedaży uzupełnij dane sprzedawcy, regulamin, politykę prywatności, dostawy, zwroty, reklamacje, VAT i ustawienia OSS zgodnie z konsultacją księgową. Zrób testowe zamówienia i sprawdź e-maile oraz mobilny wygląd.

## Opcjonalne połączenie z OSA Core

Motyw zawiera wyłączony domyślnie adapter serwerowy w `inc/osa-core.php`. Po ukończeniu zamówienia WooCommerce może on kolejkować w WP-Cron zdarzenie z hashem referencji zamówienia i łączną liczbą sztuk. Nie wysyła danych kupującego, nazw produktów, cen ani adresów. Aktywacja wymaga zmiennych serwerowych `OSA_CORE_EVENTS_ENABLED=true`, `OSA_CORE_URL` i osobnego tokenu silnika `naj-uszki` z klasyfikacją `internal`. Szczegóły: `docs/OSA_CORE_INTEGRATION.md`.
