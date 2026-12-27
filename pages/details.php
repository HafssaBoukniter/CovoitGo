<?php
    session_start();

    $user_id = $_SESSION["user_id"] ?? null;
    $isConnected = isset($user_id);

    $pageTitle = 'Détail du trajet';
    $activePage = 'trips.php';

    require_once '../config/database.php';

    $erreur = '';

    if (($_SESSION['type'] ?? '') !== 'passenger') {
        $erreur = "Seuls les passagers peuvent réserver un trajet.";
    }

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    $sql = "SELECT * FROM trips WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $trip = mysqli_fetch_assoc($result);

    if (!$trip) {
        header('Location: trips.php');
        exit;
    }

    $sql = "SELECT COALESCE(SUM(seats), 0) AS reserved_seats
            FROM reservations
            WHERE trip_id = ? AND status = 'confirmed'";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $reservation = mysqli_fetch_assoc($result);

    $reserved_seats = $reservation['reserved_seats'];

    $remaining_seats = max(0, $trip['total_seats'] - $reserved_seats);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        if (!$isConnected) {
            header('Location: login.php');
            exit;
        }

        if (($_SESSION['type'] ?? '') !== 'passenger') {
            header('Location: ../index.php');
            exit;
        }

        $seats = filter_input(INPUT_POST, 'seats', FILTER_VALIDATE_INT);
        $status = 'pending';

        if (!$seats || $seats <= 0) {

            $erreur = "Le nombre de places doit être valide.";

        } elseif ($seats > $remaining_seats) {

            $erreur = "Le nombre de places disponibles est insuffisant.";

        } else {

            $sql = "INSERT INTO reservations
                    (passenger_id, trip_id, seats, status)
                    VALUES (?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                'iiis',
                $user_id,
                $id,
                $seats,
                $status
            );

            mysqli_stmt_execute($stmt);

            header('Location: reservations.php');
            exit;
        }
    }

    $sql = "SELECT reviews.rating,
               reviews.comment,
               users.name
        FROM reviews
        INNER JOIN reservations
        ON reviews.reservation_id = reservations.id
        INNER JOIN users
        ON reservations.passenger_id = users.id
        WHERE reservations.trip_id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);

    $reviews = mysqli_stmt_get_result($stmt);

    require_once '../includes/header.php';
?>

<main>
    <section class="container section">

        <a class="text-link" href="trips.php">
            ← Retour aux trajets
        </a>

        <h1 class="page-title mt">
            <?= htmlspecialchars($trip['departure_city']) ?>
            →
            <?= htmlspecialchars($trip['arrival_city']) ?>
        </h1>

        <p class="subtitle">
            <?= htmlspecialchars($trip['date']) ?>
        </p>

        <div class="details-grid">

            <div class="panel">

                <h2>Informations du trajet</h2>

                <div class="route">

                    <div class="route-item">
                        <span class="dot"></span>

                        <strong>
                            <?= htmlspecialchars(substr($trip['time'], 0, 5)) ?>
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

                <p>
                    Statut :
                    <?= htmlspecialchars($trip['status']) ?>
                </p>

                <h2 class="mt">Avis des passagers</h2>

                <?php if (mysqli_num_rows($reviews) > 0): ?>

                    <?php while ($review = mysqli_fetch_assoc($reviews)): ?>

                        <div>
                            <strong><?= htmlspecialchars($review['name']) ?></strong>

                            <p><?= $review['rating'] ?>/5</p>

                            <p><?= htmlspecialchars($review['comment']) ?></p>
                        </div>

                    <?php endwhile; ?>

                <?php else: ?>

                    <p>Aucun avis pour ce trajet.</p>

                <?php endif; ?>

            </div>

            <form class="panel booking" method="POST">

                <h2>Réserver une place</h2>

                <p class="price">
                    <?= $trip['price'] ?> DH
                    <small>/ place</small>
                </p>

                <span class="status available">
                    <?= $remaining_seats ?> places restantes
                </span>

                <?php if ($erreur): ?>
                    <p class="error">
                        <?= htmlspecialchars($erreur) ?>
                    </p>
                <?php endif; ?>

                <input type="hidden" name="trip_id"
                       value="<?= $trip['id'] ?>">

                <div class="field">

                    <label for="seats">
                        Nombre de places
                    </label>

                    <input name="seats"
                           id="seats"
                           type="number"
                           value="<?= $remaining_seats > 0 ? 1 : 0 ?>"
                           min="1"
                           max="<?= $remaining_seats ?>"
                           <?= $remaining_seats <= 0 ? 'disabled' : '' ?>
                           required>

                </div>

                <button class="btn btn-primary btn-block"
                        type="submit"
                        <?= (!$isConnected || ($_SESSION['type'] ?? '') !== 'passenger' || $remaining_seats <= 0) ? 'disabled' : '' ?>>

                    <?= $remaining_seats <= 0 ? 'Complet' : 'Réserver' ?>

                </button>

                <?php if (!$isConnected): ?>

                    <p class="muted">
                        Connectez-vous pour confirmer votre réservation.
                    </p>

                    <a class="text-link" href="login.php">
                        Se connecter
                    </a>

                <?php endif; ?>

            </form>

        </div>

    </section>
</main>

<?php require_once '../includes/footer.php'; ?>