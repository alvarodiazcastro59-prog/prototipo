<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/database.php';

require_login();

// Carpeta de uploads
$uploadDir = __DIR__ . '/../../uploads/';
$files = glob($uploadDir . '*.csv'); // Todos los CSV
$selectedFile = $_GET['dataset'] ?? basename($files[0] ?? '');

function readCsvData($filePath) {
    $data = [];
    if (!file_exists($filePath)) return $data;

    if (($handle = fopen($filePath, 'r')) !== false) {
        $headers = fgetcsv($handle);
        while (($row = fgetcsv($handle)) !== false) {
            $rowAssoc = [];
            foreach($headers as $idx => $header) {
                $rowAssoc[$header] = $row[$idx] ?? null;
            }
            $data[] = $rowAssoc;
        }
        fclose($handle);
    }
    return $data;
}

$csvData = $selectedFile ? readCsvData($uploadDir . $selectedFile) : [];

include __DIR__ . '/../layout/header.php';
?>

<h1 style="text-align:center; margin-bottom:15px; font-family:Arial, sans-serif; font-weight:bold; color:#2c3e50;">Predicciones a 5 años: <?= htmlspecialchars($selectedFile) ?></h1>

<div style="text-align:center; margin-bottom:25px;">
    <form method="get" action="" style="display:inline-block;">
        <label for="dataset" style="font-weight:bold; margin-right:8px;">Selecciona dataset:</label>
        <select name="dataset" id="dataset" onchange="this.form.submit()" style="padding:5px 10px; border-radius:5px; border:1px solid #ccc; font-size:14px;">
            <?php foreach ($files as $file):
                $filename = basename($file);
                $selected = ($selectedFile === $filename) ? 'selected' : '';
            ?>
            <option value="<?= $filename ?>" <?= $selected ?>><?= $filename ?></option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<div style="max-width:900px; margin:auto; background:#fdfdfd; padding:20px 15px; border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.1);">
    <canvas id="chart" height="300"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
<?php
if (!empty($csvData)) {
    $labels = array_column($csvData, 'Year');
    $columns = ['Fixed telephone subscriptions','Fixed broadband subscriptions','Mobile cellular subscriptions','Number of Internet users'];

    $futureLabels = [];
    $datasets = [];

    foreach ($columns as $col) {
        // Últimos 2 valores para pendiente simple
        $values = array_map(fn($row) => isset($row[$col]) && is_numeric($row[$col]) ? floatval($row[$col]) : null, $csvData);

        $n = count($values);
        if($n < 2) continue;

        $lastYear = intval($labels[$n-1]);
        $secondLastYear = intval($labels[$n-2]);
        $lastValue = $values[$n-1] ?? 0;
        $secondLastValue = $values[$n-2] ?? 0;
        $slope = ($lastValue - $secondLastValue)/($lastYear - $secondLastYear);

        $futureYears = [];
        $futureValues = [];
        for($i=1; $i<=5; $i++){
            $futureYears[] = $lastYear + $i;
            $futureValues[] = round($lastValue + $slope*$i,2);
        }

        $futureLabels = $futureYears;

        $datasets[] = [
            "label" => $col,
            "data" => $futureValues,
            "borderColor" => "hsl(".rand(0,360).", 70%, 50%)",
            "backgroundColor" => "rgba(0,0,0,0)",
            "borderDash" => [6,4],
            "fill" => false,
            "tension" => 0.3,
            "pointRadius" => 4
        ];
    }

    echo "const labels = ".json_encode($futureLabels).";\n";
    echo "const datasets = ".json_encode($datasets).";\n";
}
?>

const ctx = document.getElementById('chart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: { labels: labels, datasets: datasets },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { 
                position: 'top', 
                labels: { font: { size:13 }, boxWidth:20, padding:10 } 
            },
            tooltip: {
                mode: 'index',
                intersect: false,
                backgroundColor: 'rgba(0,0,0,0.75)',
                titleFont: { size:14, weight:'bold' },
                bodyFont: { size:13 },
                padding:10,
                callbacks: {
                    label: function(context) {
                        return context.dataset.label + ': ' + context.raw;
                    }
                }
            }
        },
        interaction: { mode: 'nearest', intersect: false },
        scales: {
            x: {
                title: { display: true, text: 'Año', font: { size:14, weight:'bold' } },
                ticks: { font: { size:12 } },
                grid: { color:'rgba(0,0,0,0.05)' }
            },
            y: {
                beginAtZero: true,
                title: { display: true, text: 'Valor', font: { size:14, weight:'bold' } },
                ticks: { font: { size:12 } },
                grid: { color:'rgba(0,0,0,0.05)' }
            }
        }
    }
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
