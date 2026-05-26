<?php

namespace App\Core;

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\TripController;
use App\Controllers\AdminController;

class Router
{
    public function dispatch(): void
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        if ($uri === '/login') {
            $controller = new AuthController();
            $controller->login();
            return;
        }

        if ($uri === '/logout') {
            $controller = new AuthController();
            $controller->logout();
            return;
        }

        if ($uri === '/trips/create') {
            $controller = new TripController();
            $controller->create();
            return;
        }

        if (preg_match('#^/trips/show/([0-9]+)$#', $uri, $matches)) {

            $controller = new TripController();
            $controller->show((int)$matches[1]);

            return;
        }

        if (preg_match('#^/trips/edit/([0-9]+)$#', $uri, $matches)) {
            $controller = new TripController();
            $controller->edit((int)$matches[1]);
            return;
        }

        if (preg_match('#^/trips/delete/([0-9]+)$#', $uri, $matches)) {
            $controller = new TripController();
            $controller->delete((int)$matches[1]);
            return;
        }

        if ($uri === '/admin') {
            $controller = new AdminController();
            $controller->dashboard();
            return;
        }

        if ($uri === '/admin/agencies') {
            $controller = new AdminController();
            $controller->agencies();
        return;
        }
        if (preg_match('#^/admin/agencies/edit/([0-9]+)$#', $uri, $matches)) {
            $controller = new AdminController();
            $controller->editAgency((int)$matches[1]);
            return;
        }

        if (preg_match('#^/admin/agencies/delete/([0-9]+)$#', $uri, $matches)) {
            $controller = new AdminController();
            $controller->deleteAgency((int)$matches[1]);
            return;
        }
        if ($uri === '/admin/users') {
            $controller = new AdminController();
            $controller->users();
            return;
        }

        if ($uri === '/admin/trips') {
            $controller = new AdminController();
            $controller->trips();
            return;
        }

        if (preg_match('#^/admin/trips/delete/([0-9]+)$#', $uri, $matches)) {
            $controller = new AdminController();
            $controller->deleteTrip((int)$matches[1]);
            return;
        }

        $controller = new HomeController();
        $controller->index();
    }
}