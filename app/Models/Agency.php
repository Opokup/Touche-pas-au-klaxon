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
}