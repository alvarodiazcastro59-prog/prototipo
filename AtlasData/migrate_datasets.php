<?php
// migrate_datasets.php
// Migrar archivos CSV existentes a la base de datos

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Dataset.php';

$uploadsDir = __DIR__ . '/uploads/';
$defaultUserId = 1; // ID de usuario que existirá en users

try {
    $database = new Database();
    $db = $database->connect();
    $datasetModel = new Dataset($db);

    echo "🔄 Iniciando migración de datasets...\n\n";

    $csvFiles = glob($uploadsDir . '*.csv');
    if (empty($csvFiles)) {
        echo "❌ No se encontraron archivos CSV en {$uploadsDir}\n";
        exit;
    }

    echo "📁 Archivos encontrados: " . count($csvFiles) . "\n";
    foreach ($csvFiles as $f) {
        echo "  - " . basename($f) . "\n";
    }
    echo "\n";

    $migrated = 0;
    $skipped = 0;

    foreach ($csvFiles as $filePath) {
        $fileName = basename($filePath);

        // Revisar si ya está en la BD
        $stmt = $db->prepare("SELECT COUNT(*) FROM datasets WHERE name = :name AND active = 1");
        $stmt->bindParam(':name', $fileName);
        $stmt->execute();
        if ($stmt->fetchColumn() > 0) {
            echo "⏭️  Saltando {$fileName} (ya registrado)\n";
            $skipped++;
            continue;
        }

        // Contar registros
        $recordsCount = countCsvRecords($filePath);

        // Crear descripción automática
        $description = "Migrado automáticamente el " . date('d/m/Y H:i') .
                       " - {$recordsCount} registros";

        // Insertar en BD
        $result = $datasetModel->create(
            $fileName,
            $description,
            $filePath,
            $recordsCount,
            $defaultUserId
        );

        if ($result) {
            echo "✅ Migrado: {$fileName} ({$recordsCount} registros)\n";
            $migrated++;
        } else {
            echo "❌ Error al migrar: {$fileName}\n";
        }
    }

    echo "\n📊 Resumen:\n";
    echo "  ✅ Migrados: $migrated\n";
    echo "  ⏭️  Saltados: $skipped\n";
    echo "  📁 Total procesados: " . count($csvFiles) . "\n\n";

    echo "🎉 Migración completada. Ahora tus datasets aparecerán en el dashboard.\n";

} catch (Exception $e) {
    echo "💥 Error fatal: " . $e->getMessage() . "\n";
    exit(1);
}

// -------- Funciones auxiliares --------
function countCsvRecords($filePath) {
    $count = 0;
    if (($handle = fopen($filePath, 'r')) !== false) {
        $isFirstLine = true;
        while (($line = fgets($handle)) !== false) {
            if ($isFirstLine) { $isFirstLine = false; continue; }
            if (trim($line) !== '') { $count++; }
        }
        fclose($handle);
    }
    return $count;
}
