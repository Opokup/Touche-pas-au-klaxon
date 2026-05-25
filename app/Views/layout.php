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

        <?= $content ?>

    </main>

    <footer class="text-center py-4">

        © 2024 - CENEF - MVC PHP

    </footer>

</body>

</html>