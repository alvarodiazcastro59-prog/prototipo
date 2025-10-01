<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/database.php';

require_login();
include __DIR__ . '/../layout/header.php';

// Carpetas
$uploadDir = __DIR__ . '/../../uploads/';
$plotDir   = $uploadDir . 'plots/';
if (!is_dir($plotDir)) mkdir($plotDir, 0755, true);

// CSVs disponibles
$files = glob($uploadDir . '*.csv');
$selectedFile = $_GET['dataset'] ?? basename($files[0] ?? '');

// Leer CSV con fallback para filas mal formateadas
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

$csvPath = $uploadDir . $selectedFile;
$csvData = $selectedFile ? readCsvData($csvPath) : [];

// Preparar nombres de plots
$filename = pathinfo($selectedFile, PATHINFO_FILENAME);
$plots = [
    'tendencias' => "{$filename}_tendencias.png",
    'regresion'  => "{$filename}_regresion.png",
    'scatter'    => "{$filename}_scatter.png",
    'histograma' => "{$filename}_histograma.png"
];

// Ejecutar Python solo si falta algún gráfico
$pythonExe    = "C:\\Users\\radag\\AppData\\Local\\Programs\\Python\\Python313\\python.exe";
$pythonScript = __DIR__ . '/../../assets/python-scripts/generate_plots.py';
$plotsExist   = true;
foreach ($plots as $plotFile) {
    if (!file_exists($plotDir . $plotFile)) { $plotsExist = false; break; }
}

if ($selectedFile && file_exists($csvPath) && !$plotsExist) {
    $command = escapeshellcmd($pythonExe . " " 
        . escapeshellarg($pythonScript) . " " 
        . escapeshellarg($csvPath) . " " 
        . escapeshellarg($plotDir)
    );
    $output = shell_exec($command . ' 2>&1');
    if ($output) echo "<pre><strong>Output Python:</strong>\n" . htmlspecialchars($output) . "</pre>";
}

// Ruta base para imágenes en el navegador
$plotUrlBase = "/AtlasData/uploads/plots/";
?>

<style>
.compare-container { max-width: 1200px; margin: 0 auto; padding: 20px; font-family: Arial, sans-serif; }
.selector { margin-bottom: 20px; text-align: center; }
.selector select { padding: 8px 12px; border-radius: 6px; border: 1px solid #ccc; }
.graphs-wrapper { display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; }
.chart-container, .plots-container { flex: 1 1 400px; background: #f8f9fa; padding: 20px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
.plots-container { display: flex; flex-direction: column; gap: 20px; }
.plot-item img { width: 100%; height: auto; border-radius: 8px; }
h1 { text-align: center; margin-bottom: 25px; }
h2 { margin-bottom: 15px; text-align: center; font-size: 1.2rem; color: #333; }
@media (max-width: 900px) {
    .chart-container, .plots-container { flex: 1 1 100%; }
}
</style>

<div class="compare-container">
    <h1>Visualización de Gráficos</h1>

    <!-- Selector de datasets -->
    <div class="selector">
        <form method="get" action="">
            <label for="dataset">Selecciona dataset:</label>
            <select name="dataset" id="dataset" onchange="this.form.submit()">
                <?php foreach ($files as $file):
                    $filenameOpt = basename($file);
                    $selected = ($selectedFile === $filenameOpt) ? 'selected' : '';
                ?>
                <option value="<?= $filenameOpt ?>" <?= $selected ?>><?= $filenameOpt ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <!-- Contenedor principal de gráficos -->
    <div class="graphs-wrapper">
        <!-- Chart.js dinámico -->
        <div class="chart-container">
            <h2>Gráfico dinámico (Chart.js)</h2>
            <canvas id="comparisonChart"></canvas>
        </div>

        <!-- Gráficos Matplotlib -->
        <div class="plots-container">
            <h2>Gráficos Matplotlib</h2>
            <?php foreach ($plots as $type => $plotFile):
                $plotPath = $plotDir . $plotFile;
                if (file_exists($plotPath)): ?>
                    <div class="plot-item">
                        <h3><?= ucfirst($type) ?></h3>
                        <img src="<?= $plotUrlBase . $plotFile ?>" alt="<?= $type ?>">
                    </div>
            <?php endif; endforeach; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
<?php if (!empty($csvData)):
    $headers = array_keys($csvData[0]);
    $labels  = array_column($csvData, $headers[0]);

    // Filtrar solo columnas numéricas
    $numericHeaders = array_filter($headers, function($col) use ($csvData) {
        foreach ($csvData as $row) {
            if (isset($row[$col]) && is_numeric($row[$col])) return true;
        }
        return false;
    });

    $datasets = [];
    foreach($numericHeaders as $col) {
        $dataValues = array_map(fn($row) => is_numeric($row[$col]) ? floatval($row[$col]) : null, $csvData);
        $color = "rgba(".rand(0,200).",".rand(0,200).",".rand(0,200).",0.7)";
        $datasets[] = [
            "label" => $col,
            "data" => $dataValues,
            "borderColor" => $color,
            "backgroundColor" => str_replace("0.7","0.2",$color),
            "fill" => true,
            "tension" => 0.3
        ];
    }

    echo "const labels = ".json_encode($labels).";";
    echo "const datasets = ".json_encode($datasets).";";
endif; ?>

const ctx = document.getElementById('comparisonChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: { labels: labels || [], datasets: datasets || [] },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'top' },
            tooltip: { mode: 'index', intersect: false }
        },
        interaction: { mode: 'nearest', axis: 'x', intersect: false },
        scales: { y: { beginAtZero: true } }
    }
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
