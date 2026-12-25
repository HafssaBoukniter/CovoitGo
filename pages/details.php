<?php
    session_start();

    $user_id = $_SESSION["user_id"];

    $isConnected = isset($user_id);

    $pageTitle = 'Détail du trajet';
    require_once '../config/database.php';

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    $sql = "SELECT * FROM trips WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $trip = mysqli_fetch_assoc($result);

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $seats = $_POST["seats"];
        $status = 'pending';

        $sql = 'INSERT INTO reservations (passenger_id, trip_id, seats, status)
            VALUES(? , ? , ? , ?)';
        $stmt = mysqli_prepare($conn,$sql);
        mysqli_stmt_bind_param(
            $stmt,
            'iiis',
            $user_id,
            $trip['id'],
            $seats,
            $status
        );
        mysqli_stmt_execute($stmt);

        header('Location: reservations.php');
        exit;
    }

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

                <p>Les avis seront affichés ici.</p>

            </div>

            <form class="panel booking" method="post">

                <h2>Réserver une place</h2>

                <p class="price">
                    <?= $trip['price'] ?> DH
                    <small>/ place</small>
                </p>

                <span class="status available">
                    <?= $trip['total_seats'] ?> places totales
                </span>

                <input type="hidden" name="trip_id"
                       value="<?= $trip['id'] ?>">

                <div class="field">

                    <label for="seats">
                        Nombre de places
                    </label>

                    <input name="seats"
                           id="seats"
                           type="number"
                           value="1"
                           min="1"
                           max="<?= $trip['total_seats'] ?>"
                           required>

                </div>

                <button class="btn btn-primary btn-block" type="submit"
                    <?= !$isConnected ? 'disabled' : '' ?>>
                    Réserver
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