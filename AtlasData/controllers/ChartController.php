<?php
// controllers/ChartController.php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/auth.php';

class ChartController
{
    public function __construct()
    {
        require_login();
    }

    /**
     * Muestra comparaciones en gráficos.
     */
    public function comparisons()
    {
        $output = null;
        $returnCode = null;

        // Ruta al script de Python (ubicado en assets/python-scripts/)
        $scriptPath = __DIR__ . '/../assets/python-scripts/comparisons.py';

        if (file_exists($scriptPath)) {
            // Ejecutar script
            $command = escapeshellcmd("python3 " . $scriptPath);
            $output = shell_exec($command);
        }

        // Los resultados pueden ser JSON o texto desde Python
        $chartData = $output ? json_decode($output, true) : [];

        require __DIR__ . '/../views/charts/comparisons.php';
    }
}
