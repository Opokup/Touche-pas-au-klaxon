<h1 class="mb-4">Modifier un trajet</h1>

<form 
    method="POST"
    action="/trips/edit/<?= $trip['id'] ?>"
    class="card p-4 shadow-sm"
    >

    <div class="row">

        <div class="col-md-6 mb-3">
            <label class="form-label">Agence de départ</label>

            <select name="departure_agency_id" class="form-select" required>

                <?php foreach ($agencies as $agency): ?>

                    <option 
                        value="<?= $agency['id'] ?>">
                        <?= $agency['id'] == $trip['departure_agency_id'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($agency['name']) ?>
                    </option>

                <?php endforeach; ?>

            </select>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Agence d'arrivée</label>

            <select name="arrival_agency_id" class="form-select" required>

                <?php foreach ($agencies as $agency): ?>

                    <option 
                        value="<?= $agency['id'] ?>">
                        <?= $agency['id'] == $trip['arrival_agency_id'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($agency['name']) ?>
                    </option>

                <?php endforeach; ?>

            </select>
        </div>

    </div>

    <div class="row">

        <div class="col-md-6 mb-3">
            <label class="form-label">Date de départ</label>
            <input type="datetime-local"
                    name="departure_datetime"
                    class="form-control"
                    value="<?= date('Y-m-d\TH:i', strtotime($trip['departure_datetime'])) ?>"
                    required
            >
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Date d'arrivée</label>
            <input type="datetime-local" 
                    name="arrival_datetime"
                    class="form-control"
                    value="<?= date('Y-m-d\TH:i', strtotime($trip['arrival_datetime'])) ?>"
                    required
            >
        </div>

    </div>

    <div class="mb-3">
        <label class="form-label">Nombre total de places</label>

        <input
            type="number"
            name="total_places"
            class="form-control"
            min="1"
            max="9"
            value="<?= $trip['total_places'] ?>"
            required
        >
    </div>

    <button class="btn btn-dark">
        Créer le trajet
    </button>

</form>