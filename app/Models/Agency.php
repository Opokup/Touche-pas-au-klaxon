<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Agency

{
    public static function getAll(): array
    {
        $pdo = Database::getConnection();

        $sql = "SELECT * FROM agencies ORDER BY name ASC";

        $statement = $pdo->query($sql);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function create(string $name): void
{
    $pdo = Database::getConnection();

    $sql = "INSERT INTO agencies (name) VALUES (:name)";

    $statement = $pdo->prepare($sql);

    $statement->execute([
        'name' => $name
    ]);
}
public static function findById(int $id): ?array
{
    $pdo = Database::getConnection();

    $sql = "SELECT * FROM agencies WHERE id = :id LIMIT 1";

    $statement = $pdo->prepare($sql);

    $statement->execute([
        'id' => $id
    ]);

    $agency = $statement->fetch(PDO::FETCH_ASSOC);

    return $agency ?: null;
}

public static function update(int $id, string $name): void
{
    $pdo = Database::getConnection();

    $sql = "
        UPDATE agencies
        SET name = :name
        WHERE id = :id
    ";

    $statement = $pdo->prepare($sql);

    $statement->execute([
        'id' => $id,
        'name' => $name
    ]);
}

public static function delete(int $id): void
{
    $pdo = Database::getConnection();

    $sql = "DELETE FROM agencies WHERE id = :id";

    $statement = $pdo->prepare($sql);

    $statement->execute([
        'id' => $id
    ]);
}
}