<h1 class="mb-4">Modifier une agence</h1>

<form
    method="POST"
    class="card p-4 shadow-sm"
>

    <div class="mb-3">

        <label class="form-label">
            Nom de l'agence
        </label>

        <input
            type="text"
            name="name"
            class="form-control"
            value="<?= htmlspecialchars($agency['name']) ?>"
            required
        >

    </div>

    <button class="btn btn-dark">
        Modifier
    </button>

</form>