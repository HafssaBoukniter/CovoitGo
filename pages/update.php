<?php
    session_start();

    $pageTitle = 'Modifier un trajet';
    $activePage = 'mes-trajets.php';

    require_once '../config/database.php';

    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }

    if (($_SESSION['type'] ?? '') !== 'driver') {
        header('Location: ../index.php');
        exit;
    }

    $erreur = '';

    $trip_id = $_GET['id'] ?? '';
    $driver_id = $_SESSION['user_id'];

    if ($trip_id) {
        $sql = "SELECT * FROM trips WHERE id = ? AND driver_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'ii', $trip_id, $driver_id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $trip = mysqli_fetch_assoc($result);
    }

    if (empty($trip)) {
        header('Location: mes-trajets.php');
        exit;
    }

    $sql = "SELECT COALESCE(SUM(seats), 0) AS reserved_seats
            FROM reservations
            WHERE trip_id = ? AND status = 'confirmed'";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $trip_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);

    $reserved_seats = $data['reserved_seats'];

    if ($_SERVER["REQUEST_METHOD"] === 'POST') {

        $departure_city = trim($_POST["departure_city"] ?? '');
        $arrival_city = trim($_POST["arrival_city"] ?? '');
        $date = trim($_POST["date"] ?? '');
        $time = trim($_POST["time"] ?? '');
        $price = trim($_POST["price"] ?? '');
        $total_seats = trim($_POST["total_seats"] ?? '');

        if ($departure_city === "" || $arrival_city === "" ||
            $date === "" || $time === "" ||
            $price === "" || $total_seats === "") {

            $erreur = "Veuillez remplir tous les champs.";

        } elseif (!is_numeric($price) || $price <= 0 ||
                  !filter_var($total_seats, FILTER_VALIDATE_INT) ||
                  $total_seats <= 0) {

            $erreur = "Le prix et le nombre de places doivent être valides.";

        } elseif ($total_seats < $reserved_seats) {

            $erreur = "Le nombre de places est inférieur aux places déjà réservées.";

        } else {

            $status = $total_seats == $reserved_seats ? 'complet' : 'disponible';

            $sql = "UPDATE trips SET departure_city = ?,
                    arrival_city = ?, date = ?, time = ?,
                    price = ?, total_seats = ?, status = ?
                    WHERE id = ? AND driver_id = ?";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                'ssssdisii',
                $departure_city,
                $arrival_city,
                $date,
                $time,
                $price,
                $total_seats,
                $status,
                $trip_id,
                $driver_id
            );

            mysqli_stmt_execute($stmt);

            header('Location: mes-trajets.php');
            exit;
        }
    }

    require_once '../includes/header.php';
?>

<main>
    <section class="container section narrow">
        <h1 class="page-title">Modifier un trajet</h1>
        <p class="subtitle">Renseignez les informations de votre trajet.</p>

        <?php if ($erreur !== ""): ?>
            <p><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>

        <form class="panel form-grid" action="" method="POST">

            <div class="field">
                <label for="departure">Ville de départ</label>
                <input id="departure" name="departure_city"
                    placeholder="Ex. Safi" type="text"
                    value="<?= htmlspecialchars($trip['departure_city']) ?>">
            </div>

            <div class="field">
                <label for="arrival">Ville d’arrivée</label>
                <input id="arrival" name="arrival_city"
                    placeholder="Ex. Marrakech" type="text"
                    value="<?= htmlspecialchars($trip['arrival_city']) ?>">
            </div>

            <div class="field">
                <label for="date">Date</label>
                <input id="date" name="date" type="date"
                    value="<?= htmlspecialchars($trip['date']) ?>">
            </div>

            <div class="field">
                <label for="time">Heure</label>
                <input id="time" name="time" type="time"
                    value="<?= htmlspecialchars(substr($trip['time'], 0, 5)) ?>">
            </div>

            <div class="field">
                <label for="price">Prix par place (DH)</label>
                <input id="price" name="price" type="number" step="0.01"
                    value="<?= htmlspecialchars($trip['price']) ?>"
                    placeholder="75">
            </div>

            <div class="field">
                <label for="seats">Nombre de places</label>
                <input id="seats" name="total_seats" type="number"
                    value="<?= htmlspecialchars($trip['total_seats']) ?>"
                    placeholder="3">
            </div>

            <div class="form-actions full">
                <a class="btn btn-outline" href="mes-trajets.php">Mes trajets</a>
                <button class="btn btn-primary" type="submit">Modifier</button>
            </div>

        </form>
    </section>
</main>

<?php require_once '../includes/footer.php'; ?>