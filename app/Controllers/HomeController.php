<?php

namespace App\Controllers;

use App\Models\Trip;

class HomeController
{
    public function index(): void
    {
        $trips = Trip::getAvailableTrips();

        ob_start();

        require_once __DIR__ . '/../Views/home.php';

        $content = ob_get_clean();

        require_once __DIR__ . '/../Views/layout.php';
    }
}