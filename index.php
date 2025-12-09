<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projekt REST API - Wykresy Plotly</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.plot.ly/plotly-2.27.0.min.js"></script>
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }

        .main-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            color: white;
        }

        .chart-container {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .chart-container:hover {
            transform: translateY(-5px);
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="main-container">
            <div class="header">
                <h1>📊 Projekt REST API z Wykresami Plotly</h1>
                <p><strong>Autor:</strong> Jan Kowalski</p>
                <p><strong>Data:</strong> <?php echo date("d.m.Y"); ?></p>
            </div>

            <?php
            // Funkcja do pobierania danych przez CURL
            function fetchData($url)
            {
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Dla NBP API
                $output = curl_exec($ch);
                curl_close($ch);
                return json_decode($output, true);
            }

            // Ustalanie adresu bazowego (automatycznie lub ręcznie)
            $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
            $host = $_SERVER['HTTP_HOST'];
            $path = dirname($_SERVER['PHP_SELF']);
            // Jeśli uruchamiamy na localhost, to OK. Na serwerze też powinno działać.
            // Uwaga: Na niektórych hostingach wywołanie CURL do samego siebie może być zablokowane.
            // W takim przypadku trzeba użyć http://127.0.0.1/... lub pełnego adresu.
            $base_url = "$protocol://$host$path";

            // Pobieranie danych z własnych API
            $sales_data = fetchData("$base_url/api_sales.php?product=Laptop");
            $categories_data = fetchData("$base_url/api_categories.php");
            $performance_data = fetchData("$base_url/api_performance.php");
            $market_data = fetchData("$base_url/api_market.php?region=Europa");

            // Pobieranie danych z API NBP
            $nbp_usd = fetchData("http://api.nbp.pl/api/exchangerates/rates/a/usd/last/20/?format=json");
            $nbp_chf = fetchData("http://api.nbp.pl/api/exchangerates/rates/a/chf/last/20/?format=json");
            ?>

            <h2 class="section-title">Własne REST API</h2>
            <div class="row">
                <!-- Wykres 1: Sprzedaż -->
                <div class="col-lg-6">
                    <div class="chart-container">
                        <h3>Sprzedaż Miesięczna (Laptopy)</h3>
                        <div id="chart1"></div>
                    </div>
                </div>
                <!-- Wykres 2: Kategorie -->
                <div class="col-lg-6">
                    <div class="chart-container">
                        <h3>Kategorie Produktów</h3>
                        <div id="chart2"></div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Wykres 3: Wydajność -->
                <div class="col-lg-6">
                    <div class="chart-container">
                        <h3>Wydajność Pracowników</h3>
                        <div id="chart3"></div>
                    </div>
                </div>
                <!-- Wykres 4: Udział w Rynku -->
                <div class="col-lg-6">
                    <div class="chart-container">
                        <h3>Udział w Rynku (Europa)</h3>
                        <div id="chart4"></div>
                    </div>
                </div>
            </div>

            <h2 class="section-title">API NBP - Kursy Walut</h2>
            <div class="row">
                <!-- Wykres 5: USD -->
                <div class="col-lg-6">
                    <div class="chart-container">
                        <h3>USD - 20 ostatnich notowań</h3>
                        <div id="chart5"></div>
                    </div>
                </div>
                <!-- Wykres 6: CHF -->
                <div class="col-lg-6">
                    <div class="chart-container">
                        <h3>CHF - 20 ostatnich notowań</h3>
                        <div id="chart6"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Przekazanie danych z PHP do JS
        const salesData = <?php echo json_encode($sales_data['data'] ?? []); ?>;
        const categoriesData = <?php echo json_encode($categories_data['data'] ?? []); ?>;
        const performanceData = <?php echo json_encode($performance_data['data'] ?? []); ?>;
        const marketData = <?php echo json_encode($market_data['data'] ?? []); ?>;
        const nbpUsd = <?php echo json_encode($nbp_usd['rates'] ?? []); ?>;
        const nbpChf = <?php echo json_encode($nbp_chf['rates'] ?? []); ?>;

        // Wykres 1: Sprzedaż (Bar)
        if (salesData.length > 0) {
            const trace1 = {
                x: salesData.map(item => item.month),
                y: salesData.map(item => item.sales_amount),
                type: 'bar',
                marker: { color: 'rgb(102, 126, 234)' }
            };
            Plotly.newPlot('chart1', [trace1], { margin: { t: 30, b: 80 } });
        } else {
            document.getElementById('chart1').innerHTML = '<p class="text-danger">Brak danych (sprawdź połączenie CURL)</p>';
        }

        // Wykres 2: Kategorie (Pie)
        if (categoriesData.length > 0) {
            const trace2 = {
                labels: categoriesData.map(item => item.category),
                values: categoriesData.map(item => item.product_count),
                type: 'pie',
                hole: 0.4
            };
            Plotly.newPlot('chart2', [trace2], { margin: { t: 30, b: 30 } });
        }

        // Wykres 3: Wydajność (Bar)
        if (performanceData.length > 0) {
            const trace3 = {
                x: performanceData.map(item => item.employee_name),
                y: performanceData.map(item => item.performance_percentage),
                type: 'bar',
                marker: { color: performanceData.map(p => p.performance_percentage >= 100 ? 'rgb(67, 233, 123)' : 'rgb(240, 147, 251)') }
            };
            Plotly.newPlot('chart3', [trace3], { margin: { t: 30, b: 100 } });
        }

        // Wykres 4: Rynek (Pie)
        if (marketData.length > 0) {
            const trace4 = {
                labels: marketData.map(item => item.company_name),
                values: marketData.map(item => item.market_percentage),
                type: 'pie'
            };
            Plotly.newPlot('chart4', [trace4], { margin: { t: 30, b: 30 } });
        }

        // Wykres 5: USD (Line)
        if (nbpUsd.length > 0) {
            const trace5 = {
                x: nbpUsd.map(item => item.effectiveDate),
                y: nbpUsd.map(item => item.mid),
                type: 'scatter',
                mode: 'lines+markers',
                fill: 'tozeroy',
                line: { color: 'rgb(102, 126, 234)' }
            };
            Plotly.newPlot('chart5', [trace5], { margin: { t: 30, b: 80 } });
        }

        // Wykres 6: CHF (Line)
        if (nbpChf.length > 0) {
            const trace6 = {
                x: nbpChf.map(item => item.effectiveDate),
                y: nbpChf.map(item => item.mid),
                type: 'scatter',
                mode: 'lines+markers',
                fill: 'tozeroy',
                line: { color: 'rgb(240, 147, 251)' }
            };
            Plotly.newPlot('chart6', [trace6], { margin: { t: 30, b: 80 } });
        }
    </script>
</body>

</html>