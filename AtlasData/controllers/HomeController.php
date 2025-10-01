<?php
// controllers/HomeController.php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/auth.php';

class HomeController
{
    public function __construct()
    {
        require_login(); // obliga a estar logueado
    }

    /**
     * Muestra el dashboard principal.
     */
    public function dashboard()
    {
        require __DIR__ . '/../views/home/dashboard.php';
    }
}
