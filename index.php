<?php
    require_once 'config/database.php';

    $pageTitle = 'Accueil';
    $activePage = 'index.php';

    $sql = "SELECT * FROM trips
            ORDER BY date ASC, time ASC
            LIMIT 3";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    require_once 'includes/header.php';
?>

<main>
    <section class="hero">
        <div class="container hero-content">
            <div>
                <span class="eyebrow">Covoiturage au Maroc</span>

                <h1>Partagez la route,<br>voyagez mieux.</h1>

                <p>
                    Trouvez un trajet près de chez vous ou proposez vos places disponibles.
                    Voyagez simplement, ensemble.
                </p>
            </div>

            <div class="hero-route" aria-hidden="true">
                <div class="hero-ticket">
                    <span class="ticket-label">Votre prochain trajet</span>

                    <div class="ticket-city">
                        Safi <span>→</span> Marrakech
                    </div>

                    <div class="ticket-line"></div>

                    <div class="ticket-bottom">
                        <span>3 places disponibles</span>
                        <strong>75 DH</strong>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container section">

        <div class="section-head">
            <div>
                <h2>Prochains trajets</h2>
                <p>Choisissez un trajet et réservez votre place.</p>
            </div>

            <a class="text-link" href="pages/trips.php">
                Tous les trajets →
            </a>
        </div>

        <div class="cards">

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

                            <span>
                                <?= htmlspecialchars($trip['arrival_city']) ?>
                            </span>
                        </div>

                    </div>

                    <div class="trip-driver">

                        <span class="price">
                            <?= $trip['price'] ?>
                            <small>DH / place</small>
                        </span>

                    </div>

                    <a class="btn btn-outline btn-block"
                    href="pages/details.php?id=<?= $trip['id'] ?>">
                        Voir le trajet
                    </a>

                </article>

            <?php endwhile; ?>

        <?php else: ?>

            <p>Aucun trajet disponible pour le moment.</p>

        <?php endif; ?>

    </div>
    </section>

    <section class="container section">
        <div class="how">

            <h2>Comment ça marche ?</h2>

            <div class="steps">

                <div>
                    <span class="step-num">1</span>
                    <h3>Recherchez</h3>
                    <p>Indiquez vos villes de départ et d’arrivée.</p>
                </div>

                <div>
                    <span class="step-num">2</span>
                    <h3>Réservez</h3>
                    <p>Choisissez le trajet et le nombre de places.</p>
                </div>

                <div>
                    <span class="step-num">3</span>
                    <h3>Voyagez</h3>
                    <p>Partagez la route et laissez votre avis.</p>
                </div>

            </div>
        </div>
    </section>

    <section class="container section">
        <div class="publish-banner">

            <div>
                <h2>Vous prenez la route ?</h2>
                <p>Proposez vos places libres aux autres voyageurs.</p>
            </div>

            <a class="btn btn-white" href="pages/publier.php">
                Publier un trajet
            </a>

        </div>
    </section>

</main>

<?php require_once 'includes/footer.php'; ?>