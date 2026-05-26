<h1 class="mb-4">Gestion des agences</h1>

<form
    method="POST"
    action="/admin/agencies"
    class="card p-4 shadow-sm mb-5"
>

    <div class="mb-3">
        <label class="form-label">
            Nouvelle agence
        </label>

        <input
            type="text"
            name="name"
            class="form-control"
            required
        >
    </div>

    <button class="btn btn-dark">
        Ajouter
    </button>

</form>

<table class="table table-striped table-bordered">

    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>

        <?php foreach ($agencies as $agency): ?>

            <tr>
                <td><?= $agency['id'] ?></td>

                <td>
                    <?= htmlspecialchars($agency['name']) ?>
                </td>

                <td>
                    <a
                        href="/admin/agencies/edit/<?= $agency['id'] ?>"
                        class="btn btn-sm btn-warning"
                    >
                        Modifier
                    </a>

                    <a
                        href="/admin/agencies/delete/<?= $agency['id'] ?>"
                        class="btn btn-sm btn-danger"
                        onclick="return confirm('Supprimer cette agence ?')"
                    >
                        Supprimer
                    </a>
                </td>
            </tr>

        <?php endforeach; ?>

    </tbody>

</table>