<?php
require_once '../includes/auth.php';

if ($_SESSION['type'] !== 'passenger') {
    header('Location: ../index.php');
    exit;
}

$pageTitle = 'Laisser un avis';
$activePage = 'reservations.php';

require_once '../config/database.php';

$passenger_id = $_SESSION['user_id'];
$reservation_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$erreur = '';

$sql = "SELECT reservations.*,
               trips.departure_city,
               trips.arrival_city,
               trips.date
        FROM reservations
        INNER JOIN trips ON reservations.trip_id = trips.id
        WHERE reservations.id = ?
        AND reservations.passenger_id = ?
        AND reservations.status = 'confirmed'";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'ii', $reservation_id, $passenger_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$reservation = mysqli_fetch_assoc($result);

if (!$reservation || $reservation['date'] >= date('Y-m-d')) {
    header('Location: reservations.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT);
    $comment = trim($_POST['comment'] ?? '');

    if (!$rating || $rating < 1 || $rating > 5) {

        $erreur = "La note doit être comprise entre 1 et 5.";

    } elseif ($comment === '') {

        $erreur = "Veuillez saisir un commentaire.";

    } else {

        $sql = "INSERT INTO reviews (reservation_id, rating, comment)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            'iis',
            $reservation_id,
            $rating,
            $comment
        );

        mysqli_stmt_execute($stmt);

        header('Location: reservations.php');
        exit;
    }
}

require_once '../includes/header.php';
?>

<main>
    <section class="container section auth">
        <form class="panel auth-panel" method="POST" action="">

            <h1 class="page-title">Laisser un avis</h1>

            <p class="subtitle">
                Trajet
                <?= htmlspecialchars($reservation['departure_city']) ?>
                →
                <?= htmlspecialchars($reservation['arrival_city']) ?>
            </p>

            <?php if ($erreur): ?>
                <p class="error">
                    <?= htmlspecialchars($erreur) ?>
                </p>
            <?php endif; ?>

            <div class="field">
                <label for="rating">Note</label>

                <select name="rating" id="rating" required>
                    <option value="5">5 — Excellent</option>
                    <option value="4">4 — Très bien</option>
                    <option value="3">3 — Bien</option>
                    <option value="2">2 — Moyen</option>
                    <option value="1">1 — Mauvais</option>
                </select>
            </div>

            <div class="field">
                <label for="comment">Commentaire</label>

                <textarea id="comment" name="comment" rows="5"
                    placeholder="Partagez votre expérience..."
                    required></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Publier mon avis
            </button>

            <a class="text-link" href="reservations.php">
                Retour aux réservations
            </a>

        </form>
    </section>
</main>

<?php require_once '../includes/footer.php'; ?>