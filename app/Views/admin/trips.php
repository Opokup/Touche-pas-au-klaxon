<h1 class="mb-4">Gestion des trajets</h1>

<table class="table table-striped table-bordered">

    <thead class="table-dark">

        <tr>

            <th>ID</th>
            <th>Départ</th>
            <th>Destination</th>
            <th>Date départ</th>
            <th>Date arrivée</th>
            <th>Conducteur</th>
            <th>Places</th>
            <th>Actions</th>

        </tr>

    </thead>

    <tbody>

        <?php foreach ($trips as $trip): ?>

            <tr>

                <td><?= $trip['id'] ?></td>

                <td>
                    <?= htmlspecialchars($trip['departure_agency']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($trip['arrival_agency']) ?>
                </td>

                <td>
                    <?= date('d/m/Y H:i', strtotime($trip['departure_datetime'])) ?>
                </td>

                <td>
                    <?= date('d/m/Y H:i', strtotime($trip['arrival_datetime'])) ?>
                </td>

                <td>
                    <?= htmlspecialchars($trip['firstname']) ?>
                    <?= htmlspecialchars($trip['lastname']) ?>
                </td>

                <td>
                    <?= $trip['available_places'] ?>
                    /
                    <?= $trip['total_places'] ?>
                </td>

                <td>

                    <a
                        href="/admin/trips/delete/<?= $trip['id'] ?>"
                        class="btn btn-sm btn-danger"
                        onclick="return confirm('Supprimer ce trajet ?')"
                    >
                        Supprimer
                    </a>

                </td>

            </tr>

        <?php endforeach; ?>

    </tbody>

</table>