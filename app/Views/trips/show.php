<h1 class="mb-4">Détails du trajet</h1>

<div class="card shadow-sm p-4">

    <h3 class="mb-4">
        <?= htmlspecialchars($trip['departure_agency']) ?>
        →
        <?= htmlspecialchars($trip['arrival_agency']) ?>
    </h3>

    <p>
        <strong>Départ :</strong>
        <?= date('d/m/Y H:i', strtotime($trip['departure_datetime'])) ?>
    </p>

    <p>
        <strong>Arrivée :</strong>
        <?= date('d/m/Y H:i', strtotime($trip['arrival_datetime'])) ?>
    </p>

    <p>
        <strong>Places disponibles :</strong>
        <?= $trip['available_places'] ?>
    </p>

    <p>
        <strong>Places totales :</strong>
        <?= $trip['total_places'] ?>
    </p>

    <hr>

    <h4>Contact</h4>

    <p>
        <?= htmlspecialchars($trip['firstname']) ?>
        <?= htmlspecialchars($trip['lastname']) ?>
    </p>

    <p>
        <?= htmlspecialchars($trip['phone']) ?>
    </p>

    <p>
        <?= htmlspecialchars($trip['email']) ?>
    </p>

</div>