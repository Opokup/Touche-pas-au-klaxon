<?php

namespace App\Core;

/**
 * Middleware de vérification administrateur.
 */

class AdminMiddleware
{
     /**
     * Vérifie qu'un utilisateur administrateur est connecté.
     *
     * Redirige vers l'accueil si l'accès est interdit.
     *
     * @return void
     */
    public static function check(): void
    {
        if (
            !isset($_SESSION['user']) ||
            $_SESSION['user']['role'] !== 'admin'
        ) {

            $_SESSION['error'] = 'Accès interdit';

            header('Location: /');
            exit;
        }
    }
}