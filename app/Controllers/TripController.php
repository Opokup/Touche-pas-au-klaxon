<?php

namespace App\Controllers;

use App\Models\Agency;
use App\Models\Trip;

class TripController
{
    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->store();
            return;
        }

        $agencies = Agency::getAll();

        ob_start();

        require_once __DIR__ . '/../Views/trips/create.php';

        $content = ob_get_clean();

        require_once __DIR__ . '/../Views/layout.php';
    }

    private function store(): void
    {
        if (
            $_POST['departure_agency_id'] ===
            $_POST['arrival_agency_id']
        ) {
            die('Les agences doivent être différentes');
        }

        if (
            $_POST['arrival_datetime'] <=
            $_POST['departure_datetime']
        ) {
            die("La date d'arrivée doit être après le départ");
        }

        Trip::createTrip([
            'departure_agency_id' => $_POST['departure_agency_id'],
            'arrival_agency_id' => $_POST['arrival_agency_id'],
            'departure_datetime' => $_POST['departure_datetime'],
            'arrival_datetime' => $_POST['arrival_datetime'],
            'total_places' => $_POST['total_places'],
            'user_id' => $_SESSION['user']['id'],
        ]);

        header('Location: /');
        exit;
    }

    public function show(int $id): void
    {
        $trip = Trip::findById($id);

        if (!$trip) {
            die('Trajet introuvable');
        }

        ob_start();

        require_once __DIR__ . '/../Views/trips/show.php';

        $content = ob_get_clean();

        require_once __DIR__ . '/../Views/layout.php';
    }

    public function edit(int $id): void
    {
        $trip = Trip::findById($id);

        if (!$trip) {
            die('Trajet introuvable');
        }

        if ($trip['user_id'] !== $_SESSION['user']['id']) {
            die("Vous n'êtes pas autorisé à modifier ce trajet");
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Trip::updateTrip($id, [
                'departure_agency_id' => $_POST['departure_agency_id'],
                'arrival_agency_id' => $_POST['arrival_agency_id'],
                'departure_datetime' => $_POST['departure_datetime'],
                'arrival_datetime' => $_POST['arrival_datetime'],
                'total_places' => $_POST['total_places'],
            ]);

            header('Location: /');
            exit;
        }

        $agencies = Agency::getAll();

        ob_start();
        require_once __DIR__ . '/../Views/trips/edit.php';
        $content = ob_get_clean();

        require_once __DIR__ . '/../Views/layout.php';
    }

    public function delete(int $id): void
    {
        $trip = Trip::findById($id);

        if (!$trip) {
            die('Trajet introuvable');
        }

        if ($trip['user_id'] !== $_SESSION['user']['id']) {
            die("Vous n'êtes pas autorisé à supprimer ce trajet");
        }

        Trip::deleteTrip($id);

        header('Location: /');
        exit;
    }

}