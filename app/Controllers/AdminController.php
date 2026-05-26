<?php

namespace App\Controllers;

use App\Core\AdminMiddleware;
use App\Models\Agency;
use App\Models\User;
use App\Models\Trip;

class AdminController
{
    public function dashboard(): void
    {
        AdminMiddleware::check();

        ob_start();

        require_once __DIR__ . '/../Views/admin/dashboard.php';

        $content = ob_get_clean();

        require_once __DIR__ . '/../Views/layout.php';
    }

    public function agencies(): void
    {
        AdminMiddleware::check();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Agency::create($_POST['name']);

            $_SESSION['success'] = 'Agence ajoutée avec succès';

            header('Location: /admin/agencies');
            exit;
        }

        $agencies = Agency::getAll();

        ob_start();

        require_once __DIR__ . '/../Views/admin/agencies.php';

        $content = ob_get_clean();

        require_once __DIR__ . '/../Views/layout.php';
    }

    public function editAgency(int $id): void
    {
        AdminMiddleware::check();

        $agency = Agency::findById($id);

        if (!$agency) {
            die('Agence introuvable');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Agency::update(
                $id,
                $_POST['name']
            );

            $_SESSION['success'] = 'Agence modifiée avec succès';

            header('Location: /admin/agencies');
            exit;
        }

        ob_start();

        require_once __DIR__ . '/../Views/admin/edit_agency.php';

        $content = ob_get_clean();

        require_once __DIR__ . '/../Views/layout.php';
    }

    public function deleteAgency(int $id): void
    {
        AdminMiddleware::check();

        Agency::delete($id);

        $_SESSION['success'] = 'Agence supprimée avec succès';

        header('Location: /admin/agencies');
        exit;
    }

    public function users(): void
    {
        AdminMiddleware::check();

        $users = User::getAll();

        ob_start();

        require_once __DIR__ . '/../Views/admin/users.php';

        $content = ob_get_clean();

        require_once __DIR__ . '/../Views/layout.php';
    }

    public function trips(): void
    {
        AdminMiddleware::check();

        $trips = Trip::getAll();

        ob_start();

        require_once __DIR__ . '/../Views/admin/trips.php';

        $content = ob_get_clean();

        require_once __DIR__ . '/../Views/layout.php';
    }

    public function deleteTrip(int $id): void
    {
        AdminMiddleware::check();

        Trip::deleteTrip($id);

        $_SESSION['success'] = 'Trajet supprimé par l’administrateur';

        header('Location: /admin/trips');
        exit;
    }
}