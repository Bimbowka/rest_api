# Projekt REST API (PHP/MySQL) na AwardSpace

## Autor: Jan Kowalski
## Data: 9 grudnia 2024

---

## Opis Projektu

Projekt implementuje 4 REST API w PHP połączone z bazą danych MySQL na hostingu AwardSpace. Strona główna wykorzystuje PHP CURL do pobierania danych z tych API oraz z zewnętrznego API NBP, a następnie wizualizuje je za pomocą biblioteki Plotly.

---

## Struktura Plików

- `index.php` - Strona główna z wykresami
- `api_sales.php` - API sprzedaży
- `api_categories.php` - API kategorii
- `api_performance.php` - API wydajności
- `api_market.php` - API udziału w rynku
- `db_config.php` - Konfiguracja połączenia z bazą
- `database/init.sql` - Skrypt SQL do utworzenia tabel
- `docs/` - Dokumentacja i przypadki testowe

---

## Instrukcja Wdrożenia na AwardSpace

1. **Baza Danych:**
   - Zaloguj się do phpMyAdmin na AwardSpace.
   - Wybierz bazę `4694704_myguests`.
   - Zaimportuj plik `database/init.sql`.

2. **Pliki:**
   - Wgraj pliki `.php` z głównego katalogu do katalogu `public_html` (lub podkatalogu) na serwerze FTP.

3. **Uruchomienie:**
   - Wejdź na adres swojej strony (np. `http://twoja-domena.awardspace.net/index.php`).

---

## Wymagania

- PHP 7.4+
- MySQL
- Rozszerzenie PHP CURL (włączone domyślnie na AwardSpace)
