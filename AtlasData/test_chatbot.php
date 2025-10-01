<?php
/**
 * Script de Prueba del Chatbot
 * Coloca este archivo en la raíz de tu proyecto y visítalo en el navegador
 * URL: http://tu-sitio/test_chatbot.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Test del Chatbot</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .test-section {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .success { color: #22c55e; font-weight: bold; }
        .error { color: #ef4444; font-weight: bold; }
        .warning { color: #f59e0b; font-weight: bold; }
        pre {
            background: #1e293b;
            color: #e2e8f0;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
        }
        h2 {
            color: #334155;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        .status-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 8px;
        }
        .status-ok { background: #22c55e; }
        .status-error { background: #ef4444; }
        .status-warning { background: #f59e0b; }
    </style>
</head>
<body>
    <h1>🧪 Test del Sistema de Chatbot</h1>";

// ==================== TEST 1: VERIFICAR PHP ====================
echo "<div class='test-section'>
    <h2>1. Verificación de PHP</h2>";

$phpVersion = phpversion();
$phpOk = version_compare($phpVersion, '7.4', '>=');

echo "<p><span class='status-indicator " . ($phpOk ? "status-ok" : "status-error") . "'></span>";
echo ($phpOk ? "<span class='success'>✓</span>" : "<span class='error'>✗</span>");
echo " Versión de PHP: <strong>$phpVersion</strong> " . ($phpOk ? "(Compatible)" : "(Requiere 7.4+)") . "</p>";

// Verificar shell_exec
$shellExecEnabled = function_exists('shell_exec');
echo "<p><span class='status-indicator " . ($shellExecEnabled ? "status-ok" : "status-error") . "'></span>";
echo ($shellExecEnabled ? "<span class='success'>✓</span>" : "<span class='error'>✗</span>");
echo " Función shell_exec: " . ($shellExecEnabled ? "<strong>Habilitada</strong>" : "<strong>Deshabilitada</strong>") . "</p>";

echo "</div>";

// ==================== TEST 2: VERIFICAR PYTHON ====================
echo "<div class='test-section'>
    <h2>2. Verificación de Python</h2>";

if ($shellExecEnabled) {
    // Detectar Python
$pythonPaths = [
    'C:\\Users\\radag\\AppData\\Local\\Programs\\Python\\Python313\\python.exe'
];

    $pythonFound = false;
    $pythonPath = '';
    
    foreach ($pythonPaths as $path) {
        $version = @shell_exec("$path --version 2>&1");
        if (!empty($version)) {
            $pythonFound = true;
            $pythonPath = $path;
            break;
        }
    }
    
    echo "<p><span class='status-indicator " . ($pythonFound ? "status-ok" : "status-error") . "'></span>";
    echo ($pythonFound ? "<span class='success'>✓</span>" : "<span class='error'>✗</span>");
    echo " Python instalado: " . ($pythonFound ? "<strong>SÍ</strong>" : "<strong>NO</strong>") . "</p>";
    
    if ($pythonFound) {
        $version = trim(shell_exec("$pythonPath --version 2>&1"));
        echo "<p>  └─ Versión: <strong>$version</strong></p>";
        echo "<p>  └─ Ruta: <code>$pythonPath</code></p>";
        
        // Verificar Pandas
        $pandasCheck = shell_exec("$pythonPath -c \"import pandas; print('OK')\" 2>&1");
        $pandasOk = strpos($pandasCheck, 'OK') !== false;
        
        echo "<p><span class='status-indicator " . ($pandasOk ? "status-ok" : "status-error") . "'></span>";
        echo ($pandasOk ? "<span class='success'>✓</span>" : "<span class='error'>✗</span>");
        echo " Pandas instalado: " . ($pandasOk ? "<strong>SÍ</strong>" : "<strong>NO</strong>") . "</p>";
        
        if (!$pandasOk) {
            echo "<pre>Error: $pandasCheck</pre>";
            echo "<p class='warning'>⚠️ Instala Pandas con: <code>pip3 install pandas numpy</code></p>";
        }
        
        // Verificar NumPy
        $numpyCheck = shell_exec("$pythonPath -c \"import numpy; print('OK')\" 2>&1");
        $numpyOk = strpos($numpyCheck, 'OK') !== false;
        
        echo "<p><span class='status-indicator " . ($numpyOk ? "status-ok" : "status-error") . "'></span>";
        echo ($numpyOk ? "<span class='success'>✓</span>" : "<span class='error'>✗</span>");
        echo " NumPy instalado: " . ($numpyOk ? "<strong>SÍ</strong>" : "<strong>NO</strong>") . "</p>";
    }
} else {
    echo "<p class='error'>✗ No se puede verificar Python porque shell_exec está deshabilitado</p>";
}

echo "</div>";

// ==================== TEST 3: VERIFICAR ARCHIVOS ====================
echo "<div class='test-section'>
    <h2>3. Verificación de Archivos</h2>";

$files = [
    'controllers/ChatbotController.php' => 'Controlador del Chatbot',
    'assets/python-scripts/chatbot_engine.py' => 'Motor Python del Chatbot',
    'uploads/' => 'Directorio de CSV'
];

foreach ($files as $file => $description) {
    $exists = file_exists(__DIR__ . '/' . $file);
    echo "<p><span class='status-indicator " . ($exists ? "status-ok" : "status-error") . "'></span>";
    echo ($exists ? "<span class='success'>✓</span>" : "<span class='error'>✗</span>");
    echo " $description: " . ($exists ? "<strong>Encontrado</strong>" : "<strong>No encontrado</strong>") . "</p>";
    
    if ($exists) {
        echo "<p>  └─ Ruta: <code>$file</code></p>";
        
        // Si es el directorio uploads, listar CSVs
        if ($file === 'uploads/' && is_dir(__DIR__ . '/' . $file)) {
            $csvFiles = glob(__DIR__ . '/uploads/*.csv');
            echo "<p>  └─ Archivos CSV encontrados: <strong>" . count($csvFiles) . "</strong></p>";
            
            if (count($csvFiles) > 0) {
                echo "<ul style='margin-left: 40px;'>";
                foreach (array_slice($csvFiles, 0, 5) as $csv) {
                    $size = filesize($csv);
                    $sizeKB = round($size / 1024, 2);
                    echo "<li>" . basename($csv) . " <em>($sizeKB KB)</em></li>";
                }
                if (count($csvFiles) > 5) {
                    echo "<li><em>... y " . (count($csvFiles) - 5) . " más</em></li>";
                }
                echo "</ul>";
            }
        }
    }
}

echo "</div>";

// ==================== TEST 4: PRUEBA DE EJECUCIÓN ====================
if ($pythonFound && $pandasOk) {
    echo "<div class='test-section'>
        <h2>4. Prueba de Ejecución del Chatbot</h2>";
    
    $scriptPath = __DIR__ . '/assets/python-scripts/chatbot_engine.py';
    
    if (file_exists($scriptPath)) {
        $testMessage = "hola";
        $command = "$pythonPath " . escapeshellarg($scriptPath) . " " . escapeshellarg($testMessage) . " 2>&1";
        
        echo "<p>Ejecutando comando de prueba...</p>";
        echo "<pre>$command</pre>";
        
        $output = shell_exec($command);
        
        echo "<p><strong>Respuesta del chatbot:</strong></p>";
        echo "<pre>" . htmlspecialchars($output) . "</pre>";
        
        $json = json_decode($output, true);
        if ($json && isset($json['success'])) {
            if ($json['success']) {
                echo "<p class='success'>✓ El chatbot respondió correctamente</p>";
                echo "<p>Mensaje: <em>" . htmlspecialchars($json['message']) . "</em></p>";
            } else {
                echo "<p class='error'>✗ El chatbot devolvió un error</p>";
            }
        } else {
            echo "<p class='warning'>⚠️ La respuesta no es JSON válido. Revisa los errores arriba.</p>";
        }
    } else {
        echo "<p class='error'>✗ No se encontró el script de Python</p>";
    }
    
    echo "</div>";
}

// ==================== TEST 5: PRUEBA DEL CONTROLADOR ====================
echo "<div class='test-section'>
    <h2>5. Prueba del Controlador PHP</h2>";

$controllerPath = __DIR__ . '/controllers/ChatbotController.php';

if (file_exists($controllerPath)) {
    echo "<p class='success'>✓ Controlador encontrado</p>";
    echo "<p>Puedes probar el endpoint en:</p>";
    echo "<ul>";
    echo "<li><a href='controllers/ChatbotController.php?action=test' target='_blank'>Test de conexión</a></li>";
    echo "<li><a href='controllers/ChatbotController.php?action=datasets' target='_blank'>Lista de datasets</a></li>";
    echo "</ul>";
} else {
    echo "<p class='error'>✗ Controlador no encontrado</p>";
}

echo "</div>";

// ==================== RESUMEN ====================
echo "<div class='test-section'>
    <h2>📊 Resumen del Sistema</h2>";

$allOk = $phpOk && $shellExecEnabled && $pythonFound && $pandasOk;

if ($allOk) {
    echo "<p class='success' style='font-size: 18px;'>✓ ¡Todo está configurado correctamente! El chatbot debería funcionar.</p>";
    echo "<p>Próximos pasos:</p>";
    echo "<ol>";
    echo "<li>Integra el código del chatbot en tu dashboard</li>";
    echo "<li>Ajusta la ruta del endpoint API si es necesario</li>";
    echo "<li>¡Prueba el chatbot!</li>";
    echo "</ol>";
} else {
    echo "<p class='error' style='font-size: 18px;'>✗ Hay problemas que necesitan ser resueltos</p>";
    echo "<p>Revisa los errores arriba y:</p>";
    echo "<ul>";
    if (!$phpOk) echo "<li>Actualiza PHP a versión 7.4 o superior</li>";
    if (!$shellExecEnabled) echo "<li>Habilita shell_exec en php.ini (contacta a tu hosting)</li>";
    if (!$pythonFound) echo "<li>Instala Python 3.7+</li>";
    if (!$pandasOk) echo "<li>Instala pandas y numpy: <code>pip3 install pandas numpy</code></li>";
    echo "</ul>";
}

echo "</div>";

echo "<div style='text-align: center; margin-top: 40px; color: #94a3b8;'>
    <p>Script de prueba generado automáticamente</p>
</div>";

echo "</body></html>";
?>