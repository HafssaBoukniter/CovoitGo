<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $isConnected = isset($_SESSION["user_id"]);

    $pageTitle = 'Tous les trajets';
    $activePage = $activePage ?? '';

    require_once '../config/database.php';

    $sql = "SELECT * FROM trips
            ORDER BY date DESC, time DESC";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    require_once '../includes/header.php';
?>

<main>
    <section class="container section">

        <div class="section-head">
            <div>
                <h1 class="page-title">Tous les trajets</h1>

                <p class="subtitle">
                    Découvrez les trajets proposés par nos conducteurs.
                </p>
            </div>

            <?php if ($isConnected): ?>

                <a href="trips.php" class="btn btn-primary">
                    Rechercher un trajet
                </a>

            <?php else: ?>

                <button class="btn btn-primary" disabled>
                    Rechercher un trajet
                </button>

            <?php endif; ?>
        </div>

        <div class="cards" id="tripCards">

            <?php if (mysqli_num_rows($result) > 0): ?>

                <?php while ($trip = mysqli_fetch_assoc($result)): ?>

                    <article class="trip-card">

                        <div class="trip-top">

                            <span class="date">
                                <?= htmlspecialchars($trip['date']) ?>
                            </span>

                            <span class="status available">
                                <?= $trip['total_seats'] ?> places
                            </span>

                        </div>

                        <div class="route">

                            <div class="route-item">
                                <span class="dot"></span>

                                <strong>
                                    <?= htmlspecialchars(substr($trip['time'],0,5)) ?>
                                </strong>

                                <span>
                                    <?= htmlspecialchars($trip['departure_city']) ?>
                                </span>
                            </div>

                            <div class="route-item">
                                <span class="dot end"></span>

                                <strong></strong>

                                <span>
                                    <?= htmlspecialchars($trip['arrival_city']) ?>
                                </span>
                            </div>

                        </div>

                        <div class="trip-driver">

                            <span>
                                <?= htmlspecialchars($trip['status']) ?>
                            </span>

                            <span class="price">
                                <?= $trip['price'] ?>
                                <small>DH / place</small>
                            </span>

                        </div>

                        <a class="btn btn-outline btn-block"
                           href="details.php?id=<?= $trip['id'] ?>">
                            Voir le trajet
                        </a>

                    </article>

                <?php endwhile; ?>

            <?php else: ?>

                <p>Aucun trajet disponible pour le moment.</p>

            <?php endif; ?>

        </div>

        <!-- Pagination -->

        <div class="pagination" id="pagination"></div>

    </section>
</main>

<script src="../assets/js/pagination.js"></script>

<?php require_once '../includes/footer.php'; ?>