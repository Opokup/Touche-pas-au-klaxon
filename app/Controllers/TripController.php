<?php

namespace App\Controllers;

use App\Core\AuthMiddleware;
use App\Models\Agency;
use App\Models\Trip;

class TripController
{
    public function create(): void
    {
        AuthMiddleware::check();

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
        AuthMiddleware::check();

        if (
            $_POST['departure_agency_id'] ===
            $_POST['arrival_agency_id']
        ) {
            $_SESSION['error'] = 'Les agences doivent être différentes';

            header('Location: /trips/create');
            exit;
        }

        if (
            $_POST['arrival_datetime'] <=
            $_POST['departure_datetime']
        ) {
            $_SESSION['error'] = "La date d'arrivée doit être après le départ";

            header('Location: /trips/create');
            exit;
        }

        Trip::createTrip([
            'departure_agency_id' => $_POST['departure_agency_id'],
            'arrival_agency_id' => $_POST['arrival_agency_id'],
            'departure_datetime' => $_POST['departure_datetime'],
            'arrival_datetime' => $_POST['arrival_datetime'],
            'total_places' => $_POST['total_places'],
            'user_id' => $_SESSION['user']['id'],
        ]);

        $_SESSION['success'] = 'Trajet créé avec succès';

        header('Location: /');
        exit;
    }

    public function show(int $id): void
    {
        AuthMiddleware::check();

        $trip = Trip::findById($id);

        if (!$trip) {
            $_SESSION['error'] = 'Trajet introuvable';

            header('Location: /');
            exit;
        }

        ob_start();

        require_once __DIR__ . '/../Views/trips/show.php';

        $content = ob_get_clean();

        require_once __DIR__ . '/../Views/layout.php';
    }

    public function edit(int $id): void
    {
        AuthMiddleware::check();

        $trip = Trip::findById($id);

        if (!$trip) {
            $_SESSION['error'] = 'Trajet introuvable';

            header('Location: /');
            exit;
        }

        if ($trip['user_id'] !== $_SESSION['user']['id']) {
            $_SESSION['error'] = "Vous n'êtes pas autorisé à modifier ce trajet";

            header('Location: /');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (
                $_POST['departure_agency_id'] ===
                $_POST['arrival_agency_id']
            ) {
                $_SESSION['error'] = 'Les agences doivent être différentes';

                header('Location: /trips/edit/' . $id);
                exit;
            }

            if (
                $_POST['arrival_datetime'] <=
                $_POST['departure_datetime']
            ) {
                $_SESSION['error'] = "La date d'arrivée doit être après le départ";

                header('Location: /trips/edit/' . $id);
                exit;
            }

            Trip::updateTrip($id, [
                'departure_agency_id' => $_POST['departure_agency_id'],
                'arrival_agency_id' => $_POST['arrival_agency_id'],
                'departure_datetime' => $_POST['departure_datetime'],
                'arrival_datetime' => $_POST['arrival_datetime'],
                'total_places' => $_POST['total_places'],
            ]);

            $_SESSION['success'] = 'Trajet modifié avec succès';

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
        AuthMiddleware::check();

        $trip = Trip::findById($id);

        if (!$trip) {
            $_SESSION['error'] = 'Trajet introuvable';

            header('Location: /');
            exit;
        }

        if ($trip['user_id'] !== $_SESSION['user']['id']) {
            $_SESSION['error'] = "Vous n'êtes pas autorisé à supprimer ce trajet";

            header('Location: /');
            exit;
        }

        Trip::deleteTrip($id);

        $_SESSION['success'] = 'Trajet supprimé avec succès';

        header('Location: /');
        exit;
    }
}