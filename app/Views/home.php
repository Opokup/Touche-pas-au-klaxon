<h1 class="mb-4">Trajets proposés</h1>

<h1 class="mb-5">
    Pour obtenir plus d'informations sur un trajet,
    veuillez vous connecter
</h1>

<table class="table table-striped table-bordered align-middle">

    <thead class="table-dark">

        <tr>

            <th>Départ</th>
            <th>Date</th>
            <th>Heure</th>

            <th>Destination</th>
            <th>Date</th>
            <th>Heure</th>

            <th>Places</th>
            <th>Détails</th>
            <th>Actions</th>

        </tr>

    </thead>

    <tbody>

        <?php foreach ($trips as $trip): ?>

            <tr>

                <td>
                    <?= htmlspecialchars($trip['departure_agency']) ?>
                </td>

                <td>
                    <?= date('d/m/Y', strtotime($trip['departure_datetime'])) ?>
                </td>

                <td>
                    <?= date('H:i', strtotime($trip['departure_datetime'])) ?>
                </td>

                <td>
                    <?= htmlspecialchars($trip['arrival_agency']) ?>
                </td>

                <td>
                    <?= date('d/m/Y', strtotime($trip['arrival_datetime'])) ?>
                </td>

                <td>
                    <?= date('H:i', strtotime($trip['arrival_datetime'])) ?>
                </td>

                <td>
                    <?= $trip['available_places'] ?>
                </td>

                <td>

                    <a
                        href="/trips/show/<?= $trip['id'] ?>"
                        class="btn btn-sm btn-dark"
                    >
                        Voir
                    </a>

                </td>
                <td>
                    <?php if (
                        isset($_SESSION['user']) &&
                        $_SESSION['user']['id'] == $trip['user_id']
                    ): ?>

                        <a
                            href="/trips/edit/<?= $trip['id'] ?>"
                            class="btn btn-sm btn-warning"
                        >
                            Modifier
                        </a>

                        <a
                            href="/trips/delete/<?= $trip['id'] ?>"
                            class="btn btn-sm btn-danger"
                            onclick="return confirm('Supprimer ce trajet ?')"
                        >
                            Supprimer
                        </a>

                    <?php endif; ?>
                </td>
            </tr>

        <?php endforeach; ?>

    </tbody>

</table>