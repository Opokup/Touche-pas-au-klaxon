<?php

namespace App\Controllers;

use App\Models\User;

class AuthController
{
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->authenticate();
            return;
        }

        ob_start();
        require_once __DIR__ . '/../Views/auth/login.php';
        $content = ob_get_clean();

        require_once __DIR__ . '/../Views/layout.php';
    }

    private function authenticate(): void
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = User::findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            echo "Identifiants incorrects";
            return;
        }


        $_SESSION['user'] = [
            'id' => $user['id'],
            'firstname' => $user['firstname'],
            'lastname' => $user['lastname'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];

        header('Location: /');
        exit;
    }
    
    public function logout(): void
    {
        session_destroy();

        header('Location: /');
        exit;
    }
}