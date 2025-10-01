<?php
// models/Analytics.php

class Analytics
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    /**
     * Obtiene datos para el mapa global desde la tabla map_data.
     */
    public function getGlobalMapData()
    {
        $sql = "SELECT latitude, longitude, location_name, value, type 
                FROM map_data
                WHERE active = 1
                ORDER BY created_at DESC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene métricas rápidas (ejemplo de KPIs).
     */
    public function getKPIs()
    {
        $sqlUsers = "SELECT COUNT(*) AS total_users FROM users WHERE active = 1";
        $sqlDatasets = "SELECT COUNT(*) AS total_datasets FROM datasets WHERE active = 1";
        $sqlPredictions = "SELECT COUNT(*) AS total_predictions FROM predictions";

        $users = $this->conn->query($sqlUsers)->fetch();
        $datasets = $this->conn->query($sqlDatasets)->fetch();
        $predictions = $this->conn->query($sqlPredictions)->fetch();

        return [
            'users'       => $users['total_users'] ?? 0,
            'datasets'    => $datasets['total_datasets'] ?? 0,
            'predictions' => $predictions['total_predictions'] ?? 0,
        ];
    }

    /**
     * Obtiene las predicciones registradas.
     */
    public function getPredictions()
    {
        $query = "SELECT id, dataset_id, model_type, accuracy, results, created_at 
                  FROM predictions 
                  ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
