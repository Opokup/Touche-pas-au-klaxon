<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    public static function findByEmail(string $email): ?array
    {
        $pdo = Database::getConnection();

        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";

        $statement = $pdo->prepare($sql);
        $statement->execute([
            'email' => $email
        ]);

        $user = $statement->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }
    public static function getAll(): array
    {
        $pdo = Database::getConnection();

        $sql = "
            SELECT
                id,
                firstname,
                lastname,
                email,
                phone,
                role
            FROM users
            ORDER BY lastname ASC
        ";

        $statement = $pdo->query($sql);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}