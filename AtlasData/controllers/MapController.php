<?php
// controllers/MapController.php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../models/Analytics.php';

class MapController
{
    private $db;
    private $analyticsModel;

    public function __construct()
    {
        require_login();
        $database = new Database();
        $this->db = $database->connect();
        $this->analyticsModel = new Analytics($this->db);
    }

    /**
     * Muestra el mapa global con datos.
     */
    public function globalMap()
    {
        // Traer datos desde el modelo Analytics
        $mapData = $this->analyticsModel->getGlobalMapData();

        require __DIR__ . '/../views/maps/global.php';
    }
}
