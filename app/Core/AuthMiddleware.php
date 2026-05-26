<?php

namespace App\Core;

/**
 * Middleware de vérification utilisateur connecté.
 */

class AuthMiddleware
{
     /**
     * Vérifie qu'un utilisateur est connecté.
     *
     * Redirige vers la page de connexion si nécessaire.
     *
     * @return void
     */
    public static function check(): void
    {
        if (!isset($_SESSION['user'])) {

            $_SESSION['error'] = 'Veuillez vous connecter';

            header('Location: /login');
            exit;
        }
    }
}