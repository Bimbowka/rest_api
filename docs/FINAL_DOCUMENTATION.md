# PROJEKT REST API Z WYKRESAMI PLOTLY (PHP/MySQL)

## Dokumentacja Końcowa

---

## 1. INFORMACJE PODSTAWOWE

**Imię i nazwisko:** Jan Kowalski  
**Data:** 9 grudnia 2024  
**Hosting:** AwardSpace (fdb1034.awardspace.net)  
**Technologie:** PHP, MySQL, JavaScript (Plotly), Bootstrap

---

## 2. OPIS PROJEKTU

Projekt składa się z:
- **4 REST API w PHP** udostępniających dane z bazy MySQL
- **Strony głównej (index.php)**, która pobiera dane za pomocą PHP CURL i wyświetla je na wykresach
- **Bazy danych MySQL** na hostingu AwardSpace
- **Kompletnej dokumentacji**

---

## 3. ZRZUT EKRANU STRONY

*(Tutaj wstaw zrzut ekranu po uruchomieniu strony na hostingu)*
![Mockup Strony](/home/d1spet43r/.gemini/antigravity/brain/7c2ec885-97d3-4f30-b63e-1febce4fc5bc/webpage_mockup_1765273782478.png)

---

## 4. INSTRUKCJA INSTALACJI NA AWARDSPACE

1. **Baza Danych:**
   - Zaloguj się do phpMyAdmin na AwardSpace.
   - Wybierz bazę `4694704_myguests`.
   - Zaimportuj plik `database/init.sql` (lub skopiuj jego zawartość do zakładki SQL).

2. **Pliki PHP:**
   - Wgraj wszystkie pliki z katalogu głównego (`index.php`, `api_*.php`, `db_config.php`) na serwer FTP do katalogu publicznego (np. `public_html`).

3. **Uruchomienie:**
   - Otwórz w przeglądarce adres swojej strony, np. `http://twoja-domena.awardspace.net/index.php`.

---

## 5. KOD ŹRÓDŁOWY

### 5.1. Konfiguracja Bazy (db_config.php)
```php
<?php
$host = "fdb1034.awardspace.net";
$user = "4694704_myguests";
$pass = "L(%1fb)E0NYwZ6aN";
$db = "4694704_myguests";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]));
}
$conn->set_charset("utf8");
?>
```

### 5.2. API Sprzedaży (api_sales.php)
```php
<?php
header("Content-Type: application/json; charset=UTF-8");
require_once 'db_config.php';

$product = isset($_GET['product']) ? $_GET['product'] : null;
$sql = "SELECT * FROM monthly_sales WHERE 1=1";
if ($product) {
    $sql .= " AND product = '" . $conn->real_escape_string($product) . "'";
}
$result = $conn->query($sql);
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode(["status" => "success", "data" => $data]);
$conn->close();
?>
```
*(Pozostałe pliki API są analogiczne)*

### 5.3. Strona Główna (index.php) - Fragment CURL
```php
function fetchData($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $output = curl_exec($ch);
    curl_close($ch);
    return json_decode($output, true);
}

// Pobieranie danych
$sales_data = fetchData("$base_url/api_sales.php?product=Laptop");
// ...
```

---

## 6. WIDOKI TABEL W BAZIE DANYCH

### Tabela: monthly_sales
| id | month | product | sales_amount | year |
|----|-------|---------|--------------|------|
| 1  | Styczeń | Laptop | 150000.00 | 2024 |
| ... | ... | ... | ... | ... |

### Tabela: product_categories
| id | category | product_count | percentage |
|----|----------|---------------|------------|
| 1  | Elektronika | 450 | 35.50 |
| 2  | Odzież | 320 | 25.20 |

### Tabela: employee_performance
| id | employee_name | department | performance_percentage |
|----|---------------|------------|------------------------|
| 1  | Anna Kowalska | Sprzedaż | 125.00 |

### Tabela: market_share
| id | region | company_name | market_percentage |
|----|--------|--------------|-------------------|
| 1  | Europa | TechCorp | 28.50 |

---

## 7. PRZYPADKI TESTOWE

Szczegółowe przypadki testowe znajdują się w pliku `docs/test_cases.md`.

**Przykład testu API:**
1. Wejdź na `http://.../api_sales.php`
2. Oczekiwany wynik: JSON z listą sprzedaży.

---

**Autor:** Jan Kowalski  
**Data:** 9 grudnia 2024
