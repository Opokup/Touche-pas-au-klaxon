<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Touche pas au klaxon</title>

    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body class="bg-light d-flex flex-column min-vh-100">

    <header class="container mt-3">

        <nav class="navbar navbar-expand-lg border border-dark rounded-pill px-4 py-3 bg-white">

            <a class="navbar-brand fw-bold" href="/">
                Touche pas au klaxon
            </a>

            <div class="ms-auto d-flex align-items-center gap-3">

                <?php if (isset($_SESSION['user'])): ?>

                <?php if ($_SESSION['user']['role'] === 'admin'): ?>

                    <a href="/admin" class="btn btn-primary rounded-3">
                        Dashboard admin
                    </a>

                <?php endif; ?>

                    <a href="/trips/create" class="btn btn-dark rounded-3">
                        Proposer un trajet
                    </a>

                    <span>
                        <?= htmlspecialchars($_SESSION['user']['firstname']) ?>
                        <?= htmlspecialchars($_SESSION['user']['lastname']) ?>
                    </span>

                    <a href="/logout" class="btn btn-outline-dark rounded-3">
                        Déconnexion
                    </a>

                <?php else: ?>

                    <a href="/login" class="btn btn-dark rounded-3">
                        Connexion
                    </a>

                <?php endif; ?>

            </div>

        </nav>

    </header>

    <main class="container py-5 flex-grow-1">

    <?php if (isset($_SESSION['success'])): ?>

        <div class="alert alert-success alert-dismissible fade show">

            <?= $_SESSION['success'] ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>

        </div>

        <?php unset($_SESSION['success']); ?>

    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>

        <div class="alert alert-danger alert-dismissible fade show">

            <?= $_SESSION['error'] ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>

        </div>

        <?php unset($_SESSION['error']); ?>

    <?php endif; ?>

        <?= $content ?>

    </main>

    <footer class="text-center py-4">

        © 2024 - CENEF - MVC PHP

    </footer>

    <script
        src="/node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"
    ></script>

</body>

</html>