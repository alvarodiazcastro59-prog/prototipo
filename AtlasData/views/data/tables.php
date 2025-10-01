<?php include_once __DIR__ . '/../layout/header.php'; ?>

<div class="datasets-container">
    <h1>Datasets Disponibles</h1>

    <?php
    $uploadsDir = __DIR__ . '/../../uploads/';
    $files = [];
    
    if (is_dir($uploadsDir)) {
        $scandir = scandir($uploadsDir);
        foreach ($scandir as $file) {
            if ($file != '.' && $file != '..' && pathinfo($file, PATHINFO_EXTENSION) == 'csv') {
                $filePath = $uploadsDir . $file;
                $files[] = [
                    'name' => $file,
                    'path' => $filePath,
                    'size' => filesize($filePath)
                ];
            }
        }
    }

    // Verificar si se seleccionó un archivo para mostrar
    $selectedFile = null;
    $csvData = [];
    if (isset($_GET['view']) && !empty($_GET['view'])) {
        $requestedFile = $_GET['view'];
        $filePath = $uploadsDir . $requestedFile;
        
        // Verificar que el archivo existe y es seguro
        if (file_exists($filePath) && pathinfo($filePath, PATHINFO_EXTENSION) == 'csv') {
            $selectedFile = $requestedFile;
            
            // Leer el archivo CSV
            if (($handle = fopen($filePath, "r")) !== FALSE) {
                $headers = fgetcsv($handle, 1000, ",");
                $rowCount = 0;
                while (($data = fgetcsv($handle, 1000, ",")) !== FALSE && $rowCount < 100) { // Limitar a 100 filas
                    $csvData[] = $data;
                    $rowCount++;
                }
                fclose($handle);
            }
        }
    }
    ?>

    <?php if ($selectedFile): ?>
        <!-- Mostrar contenido del CSV seleccionado -->
        <div class="csv-viewer">
            <div class="csv-header">
                <h2>📊 Contenido de: <?= htmlspecialchars($selectedFile) ?></h2>
                <div class="csv-actions">
                    <a href="?" class="btn btn-secondary">← Volver a la lista</a>
                    <span class="csv-info">Mostrando primeras 100 filas</span>
                </div>
            </div>
            
            <?php if (!empty($headers) && !empty($csvData)): ?>
                <div class="table-responsive csv-table-container">
                    <table class="csv-table">
                        <thead>
                            <tr>
                                <?php foreach ($headers as $header): ?>
                                    <th><?= htmlspecialchars($header) ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($csvData as $row): ?>
                                <tr>
                                    <?php foreach ($row as $cell): ?>
                                        <td><?= htmlspecialchars($cell) ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="csv-stats">
                    <div class="stat-item">
                        <i class="fas fa-table"></i>
                        <span><?= count($headers) ?> columnas</span>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-list"></i>
                        <span><?= count($csvData) ?> filas mostradas</span>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-hdd"></i>
                        <span><?= round(filesize($uploadsDir . $selectedFile)/1024, 2) ?> KB</span>
                    </div>
                </div>
            <?php else: ?>
                <div class="csv-error">
                    <i class="fas fa-exclamation-triangle"></i>
                    <p>No se pudo leer el contenido del archivo CSV.</p>
                </div>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <!-- Mostrar lista de datasets -->
        <div class="table-responsive">
            <table class="datasets-table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Tamaño (KB)</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($files)): ?>
                        <?php foreach ($files as $file): ?>
                            <tr>
                                <td><?= htmlspecialchars($file['name']) ?></td>
                                <td><?= round($file['size']/1024, 2) ?></td>
                                <td>
                                    <a href="?view=<?= urlencode($file['name']) ?>" class="btn btn-primary btn-sm">
                                        <i class="fas fa-eye"></i> Ver
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3" class="no-datasets">No hay datasets disponibles en la carpeta uploads.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<style>
.datasets-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.datasets-container h1 {
    color: #2d3748;
    margin-bottom: 30px;
    font-size: 2rem;
    font-weight: 700;
}

/* Tabla de datasets */
.table-responsive {
    overflow-x: auto;
    margin-bottom: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
}

.datasets-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 12px;
    overflow: hidden;
}

.datasets-table th {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 16px;
    text-align: left;
    font-weight: 600;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.datasets-table td {
    padding: 16px;
    border-bottom: 1px solid #e2e8f0;
    color: #4a5568;
}

.datasets-table tr:hover {
    background-color: #f8fafc;
}

.no-datasets {
    text-align: center;
    color: #a0aec0;
    font-style: italic;
    padding: 40px 16px;
}

/* Botones */
.btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    font-size: 0.875rem;
    transition: all 0.2s ease;
    border: none;
    cursor: pointer;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.btn-secondary {
    background: #e2e8f0;
    color: #4a5568;
}

.btn-secondary:hover {
    background: #cbd5e0;
    transform: translateY(-1px);
}

.btn-sm {
    padding: 6px 12px;
    font-size: 0.8rem;
}

/* Visor de CSV */
.csv-viewer {
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    overflow: hidden;
    margin-bottom: 30px;
}

.csv-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.csv-header h2 {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 600;
}

.csv-actions {
    display: flex;
    align-items: center;
    gap: 15px;
}

.csv-info {
    background: rgba(255, 255, 255, 0.2);
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 500;
}

/* Tabla CSV */
.csv-table-container {
    max-height: 600px;
    overflow: auto;
}

.csv-table {
    width: 100%;
    border-collapse: collapse;
}

.csv-table th {
    background: #f8fafc;
    color: #2d3748;
    padding: 12px;
    text-align: left;
    font-weight: 600;
    font-size: 0.875rem;
    border-bottom: 2px solid #e2e8f0;
    position: sticky;
    top: 0;
    z-index: 10;
}

.csv-table td {
    padding: 12px;
    border-bottom: 1px solid #f1f5f9;
    color: #4a5568;
    font-size: 0.875rem;
    white-space: nowrap;
}

.csv-table tr:hover {
    background-color: #f8fafc;
}

.csv-table tr:nth-child(even) {
    background-color: #fafbfc;
}

.csv-table tr:nth-child(even):hover {
    background-color: #f1f5f9;
}

/* Estadísticas */
.csv-stats {
    display: flex;
    justify-content: center;
    gap: 30px;
    padding: 20px;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    flex-wrap: wrap;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #4a5568;
    font-weight: 500;
}

.stat-item i {
    color: #667eea;
    font-size: 1.1rem;
}

/* Error */
.csv-error {
    padding: 40px;
    text-align: center;
    color: #e53e3e;
}

.csv-error i {
    font-size: 2rem;
    margin-bottom: 15px;
}

/* Responsive */
@media (max-width: 768px) {
    .datasets-container {
        padding: 15px;
    }
    
    .csv-header {
        flex-direction: column;
        text-align: center;
    }
    
    .csv-stats {
        flex-direction: column;
        gap: 15px;
    }
    
    .csv-table th,
    .csv-table td {
        padding: 8px;
        font-size: 0.8rem;
    }
    
    .datasets-table th,
    .datasets-table td {
        padding: 12px 8px;
    }
}
</style>

<?php include_once __DIR__ . '/../layout/footer.php'; ?>