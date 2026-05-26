<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Trip
{
    /**
     * Récupère les trajets disponibles.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function getAvailableTrips(): array
    {
        $pdo = Database::getConnection();

        $sql = "
            SELECT
                trips.id,
                trips.user_id,
                departure_agency.name AS departure_agency,
                arrival_agency.name AS arrival_agency,
                departure_datetime,
                arrival_datetime,
                available_places
            FROM trips

            INNER JOIN agencies AS departure_agency
                ON trips.departure_agency_id = departure_agency.id

            INNER JOIN agencies AS arrival_agency
                ON trips.arrival_agency_id = arrival_agency.id

            WHERE available_places > 0
            AND departure_datetime >= NOW()

            ORDER BY departure_datetime ASC
        ";

        $statement = $pdo->query($sql);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function createTrip(array $data): void
    {
        $pdo = Database::getConnection();

        $sql = "
            INSERT INTO trips (
                departure_agency_id,
                arrival_agency_id,
                departure_datetime,
                arrival_datetime,
                total_places,
                available_places,
                user_id
            ) VALUES (
                :departure_agency_id,
                :arrival_agency_id,
                :departure_datetime,
                :arrival_datetime,
                :total_places,
                :available_places,
                :user_id
            )
        ";

        $statement = $pdo->prepare($sql);

        $statement->execute([
            'departure_agency_id' => $data['departure_agency_id'],
            'arrival_agency_id' => $data['arrival_agency_id'],
            'departure_datetime' => $data['departure_datetime'],
            'arrival_datetime' => $data['arrival_datetime'],
            'total_places' => $data['total_places'],
            'available_places' => $data['total_places'],
            'user_id' => $data['user_id'],
        ]);
    }
    /**
     * Récupère un trajet par son identifiant.
     *
     * @param int $id
     * @return array<string, mixed>|null
     */
    public static function findById(int $id): ?array 
    {
        $pdo = Database::getConnection();

        $sql = "
            SELECT
                trips.*,

                departure_agency.name AS departure_agency,
                arrival_agency.name AS arrival_agency,

                users.firstname,
                users.lastname,
                users.phone,
                users.email

            FROM trips

            INNER JOIN agencies AS departure_agency
                ON trips.departure_agency_id = departure_agency.id

            INNER JOIN agencies AS arrival_agency
                ON trips.arrival_agency_id = arrival_agency.id

            INNER JOIN users
                ON trips.user_id = users.id

            WHERE trips.id = :id

            LIMIT 1
        ";

        $statement = $pdo->prepare($sql);

        $statement->execute([
            'id' => $id
        ]);

        $trip = $statement->fetch(PDO::FETCH_ASSOC);

        return $trip ?: null;
    }

    public static function updateTrip(int $id, array $data): void
    {
        $pdo = Database::getConnection();

        $sql = "
            UPDATE trips
            SET
                departure_agency_id = :departure_agency_id,
                arrival_agency_id = :arrival_agency_id,
                departure_datetime = :departure_datetime,
                arrival_datetime = :arrival_datetime,
                total_places = :total_places,
                available_places = :available_places
            WHERE id = :id
        ";

        $statement = $pdo->prepare($sql);

        $statement->execute([
            'id' => $id,
            'departure_agency_id' => $data['departure_agency_id'],
            'arrival_agency_id' => $data['arrival_agency_id'],
            'departure_datetime' => $data['departure_datetime'],
            'arrival_datetime' => $data['arrival_datetime'],
            'total_places' => $data['total_places'],
            'available_places' => $data['total_places'],
        ]);
    }

    public static function deleteTrip(int $id): void
    {
        $pdo = Database::getConnection();

        $sql = "DELETE FROM trips WHERE id = :id";

        $statement = $pdo->prepare($sql);

        $statement->execute([
            'id' => $id
        ]);
    }
    public static function getAll(): array
    {
        $pdo = Database::getConnection();

        $sql = "
            SELECT
                trips.id,

                departure_agency.name AS departure_agency,
                arrival_agency.name AS arrival_agency,

                departure_datetime,
                arrival_datetime,

                total_places,
                available_places,

                users.firstname,
                users.lastname

            FROM trips

            INNER JOIN agencies AS departure_agency
                ON trips.departure_agency_id = departure_agency.id

            INNER JOIN agencies AS arrival_agency
                ON trips.arrival_agency_id = arrival_agency.id

            INNER JOIN users
                ON trips.user_id = users.id

            ORDER BY departure_datetime ASC
        ";

        $statement = $pdo->query($sql);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}