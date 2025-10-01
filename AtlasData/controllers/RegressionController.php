<?php
// controllers/RegressionController.php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/auth.php';

class RegressionController
{
    public function __construct()
    {
        require_login();
    }

    /**
     * Ejecuta un modelo de regresión en Python y muestra resultados.
     */
    public function predictions()
    {
        $output = null;

        // Ruta al script de Python (ubicado en assets/python-scripts/)
        $scriptPath = __DIR__ . '/../assets/python-scripts/regression.py';

        if (file_exists($scriptPath)) {
            // Ejecutar script de predicciones
            $command = escapeshellcmd("python3 " . $scriptPath);
            $output = shell_exec($command);
        }

        // Se espera que el script devuelva JSON
        $predictions = $output ? json_decode($output, true) : [];

        require __DIR__ . '/../views/regression/predictions.php';
    }
}
