# Przypadki Testowe REST API (PHP)

## Autor: Jan Kowalski
## Data: 9 grudnia 2024

---

## API 1: Sprzedaż Miesięczna (api_sales.php)

### Przypadek Testowy 1.1: Pobranie wszystkich danych sprzedaży
**ID:** TC-SALES-001  
**Priorytet:** Wysoki  
**Typ:** Pozytywny  

**Opis:**  
Test sprawdza poprawność pobrania wszystkich rekordów sprzedaży miesięcznej z bazy danych.

**Kroki testowe:**
1. Otwórz przeglądarkę lub użyj CURL
2. Wejdź na adres: `http://twoja-domena.awardspace.net/api_sales.php`
3. Sprawdź odpowiedź serwera

**Oczekiwany rezultat:**
- Status HTTP: 200 OK
- Format JSON
- Zwrócono listę rekordów sprzedaży

---

### Przypadek Testowy 1.2: Filtrowanie sprzedaży według produktu
**ID:** TC-SALES-002  
**Priorytet:** Wysoki  
**Typ:** Pozytywny  

**Opis:**  
Test sprawdza poprawność filtrowania danych sprzedaży według nazwy produktu.

**Kroki testowe:**
1. Otwórz przeglądarkę lub użyj CURL
2. Wejdź na adres: `http://twoja-domena.awardspace.net/api_sales.php?product=Laptop`
3. Sprawdź odpowiedź serwera

**Oczekiwany rezultat:**
- Zwrócono tylko rekordy dla produktu "Laptop"

---

## API 2: Kategorie Produktów (api_categories.php)

### Przypadek Testowy 2.1: Pobranie wszystkich kategorii
**ID:** TC-CAT-001  
**Priorytet:** Wysoki  
**Typ:** Pozytywny  

**Kroki testowe:**
1. Wejdź na adres: `http://twoja-domena.awardspace.net/api_categories.php`

**Oczekiwany rezultat:**
- Zwrócono 5 kategorii produktów
- Suma procentów ≈ 100%

---

### Przypadek Testowy 2.2: Filtrowanie według minimalnej liczby
**ID:** TC-CAT-002  
**Priorytet:** Średni  
**Typ:** Pozytywny  

**Kroki testowe:**
1. Wejdź na adres: `http://twoja-domena.awardspace.net/api_categories.php?min_count=200`

**Oczekiwany rezultat:**
- Zwrócono tylko kategorie z liczbą produktów >= 200

---

## API 3: Wydajność Pracowników (api_performance.php)

### Przypadek Testowy 3.1: Pobranie danych wydajności
**ID:** TC-PERF-001  
**Priorytet:** Wysoki  
**Typ:** Pozytywny  

**Kroki testowe:**
1. Wejdź na adres: `http://twoja-domena.awardspace.net/api_performance.php`

**Oczekiwany rezultat:**
- Zwrócono listę pracowników posortowaną wg wydajności

---

### Przypadek Testowy 3.2: Top 3 pracowników
**ID:** TC-PERF-002  
**Priorytet:** Średni  
**Typ:** Pozytywny  

**Kroki testowe:**
1. Wejdź na adres: `http://twoja-domena.awardspace.net/api_performance.php?top=3`

**Oczekiwany rezultat:**
- Zwrócono 3 najlepszych pracowników

---

## API 4: Udział w Rynku (api_market.php)

### Przypadek Testowy 4.1: Wszystkie dane rynkowe
**ID:** TC-MKT-001  
**Priorytet:** Wysoki  
**Typ:** Pozytywny  

**Kroki testowe:**
1. Wejdź na adres: `http://twoja-domena.awardspace.net/api_market.php`

**Oczekiwany rezultat:**
- Zwrócono dane udziału w rynku dla wszystkich regionów

---

### Przypadek Testowy 4.2: Filtrowanie według regionu
**ID:** TC-MKT-002  
**Priorytet:** Wysoki  
**Typ:** Pozytywny  

**Kroki testowe:**
1. Wejdź na adres: `http://twoja-domena.awardspace.net/api_market.php?region=Europa`

**Oczekiwany rezultat:**
- Zwrócono tylko firmy z regionu Europa
