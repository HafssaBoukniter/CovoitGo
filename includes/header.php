<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $pageTitle ?> | CovoitGo</title>

    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body>

    <header class="header">
        <div class="container nav">

            <a class="brand" href="/index.php">
                <span class="brand-mark">CG</span>
                Covoit<span>Go</span>
            </a>

            <button class="menu-toggle" type="button"
                aria-label="Ouvrir le menu"
                aria-expanded="false">
                ☰
            </button>

            <nav class="nav-links" aria-label="Navigation principale">

                <a class="<?= $activePage === 'index.php' ? 'active' : '' ?>"
                    href="/index.php">
                    Accueil
                </a>

                <a class="<?= $activePage === 'search.php' ? 'active' : '' ?>"
                    href="/pages/search.php">
                    Rechercher
                </a>

                <?php if (isset($_SESSION['type']) && $_SESSION['type'] === 'driver'): ?>
                    <a class="<?= $activePage === 'mes-trajets.php' ? 'active' : '' ?>"
                        href="/pages/mes-trajets.php">
                        Mes trajets publiés
                    </a>
                <?php endif; ?>

                <?php if (isset($_SESSION['type']) && $_SESSION['type'] === 'passenger'): ?>
                    <a class="<?= $activePage === 'reservations.php' ? 'active' : '' ?>"
                        href="/pages/reservations.php">
                        Mes réservations
                    </a>
                <?php endif; ?>

                <a class="mobile-login" href="/pages/login.php">
                    Connexion
                </a>

            </nav>

            <?php if (isset($_SESSION["user_id"])): ?>
                <a class="btn btn-outline" href="/pages/logout.php">
                    Déconnexion
                </a>
            <?php else: ?>
                <a class="btn btn-outline" href="/pages/login.php">
                    Connexion
                </a>
            <?php endif; ?>

        </div>
    </header>