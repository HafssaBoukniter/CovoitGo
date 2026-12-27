<?php
    $pageTitle = 'Mes réservations';
    $activePage = 'reservations.php';

    require_once '../includes/auth.php';

    if ($_SESSION['type'] !== 'passenger') {
        header('Location: ../index.php');
        exit;
    }
    
    require_once '../config/database.php';

    $passenger_id = $_SESSION['user_id'];

    $sql = "SELECT reservations.*,
                   trips.departure_city,
                   trips.arrival_city,
                   trips.date,
                   trips.time,
                   trips.price,
                   users.name AS driver_name
            FROM reservations
            INNER JOIN trips ON reservations.trip_id = trips.id
            INNER JOIN users ON trips.driver_id = users.id
            WHERE reservations.passenger_id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $passenger_id);
    mysqli_stmt_execute($stmt);

    $reservations = mysqli_stmt_get_result($stmt);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $reservation_id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($reservation_id) {

            $sql = "UPDATE reservations
                    SET status = 'cancelled'
                    WHERE id = ? AND passenger_id = ?
                    AND status IN ('pending', 'confirmed')";

            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'ii', $reservation_id, $passenger_id);
            mysqli_stmt_execute($stmt);

            if (mysqli_stmt_affected_rows($stmt) > 0) {

                $sql = "UPDATE trips
                        SET status = 'disponible'
                        WHERE id = (
                            SELECT trip_id FROM reservations
                            WHERE id = ? AND passenger_id = ?
                        )
                        AND total_seats > (
                            SELECT COALESCE(SUM(seats), 0)
                            FROM reservations
                            WHERE trip_id = trips.id
                            AND status = 'confirmed'
                        )";

                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, 'ii', $reservation_id, $passenger_id);
                mysqli_stmt_execute($stmt);
            }
        }

        header('Location: reservations.php');
        exit;
    }

require_once '../includes/header.php';
?>

    require_once '../includes/header.php';
?>

<main>

    <section class="container section">

        <div class="section-head">
            <div>
                <h1 class="page-title">Mes réservations</h1>
                <p class="subtitle">
                    Retrouvez les trajets que vous avez réservés.
                </p>
            </div>

            <a class="btn btn-primary" href="trips.php">
                Rechercher un trajet
            </a>
        </div>

        <div class="tabs">
            <a class="selected" href="reservations.php">
                Mes réservations
            </a>
        </div>

        <div class="table-panel">
            <table>
                <thead>
                    <tr>
                        <th>Trajet</th>
                        <th>Date et heure</th>
                        <th>Places</th>
                        <th>Total</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php while ($reservation = mysqli_fetch_assoc($reservations)): ?>

                        <tr>
                            <td>
                                <strong>
                                    <?= htmlspecialchars($reservation['departure_city']) ?>
                                    →
                                    <?= htmlspecialchars($reservation['arrival_city']) ?>
                                </strong>

                                <small>
                                    <?= htmlspecialchars($reservation['driver_name']) ?>
                                </small>
                            </td>

                            <td>
                                <?= date('d/m/Y', strtotime($reservation['date'])) ?>
                                ·
                                <?= htmlspecialchars(substr($reservation['time'], 0, 5)) ?>
                            </td>

                            <td><?= $reservation['seats'] ?></td>

                            <td>
                                <?= $reservation['seats'] * $reservation['price'] ?> DH
                            </td>

                            <td>
                                <?php if ($reservation['status'] === 'confirmed'): ?>

                                    <span class="status available">
                                        Confirmée
                                    </span>

                                <?php elseif ($reservation['status'] === 'pending'): ?>

                                    <span class="status pending">
                                        En attente
                                    </span>

                                <?php elseif ($reservation['status'] === 'completed'): ?>

                                    <span class="status complete">
                                        Terminée
                                    </span>

                                <?php elseif ($reservation['status'] === 'cancelled'): ?>

                                    <span class="status">
                                        Annulée
                                    </span>

                                <?php endif; ?>
                            </td>

                            <td>
                                <?php if ($reservation['status'] === 'confirmed' && $reservation['date'] < date('Y-m-d')): ?>

                                    <a class="text-link"
                                       href="avis.php?id=<?= $reservation['id'] ?>">
                                        Laisser un avis
                                    </a>

                                <?php elseif ($reservation['status'] === 'pending' ||
                                              $reservation['status'] === 'confirmed'): ?>

                                    <form action="" method="POST" style="display: inline;" onsubmit="return confirm('Voulez-vous annuler cette réservation ?')">
                                        <input type="hidden" name="id" value="<?= $reservation['id'] ?>">
                                        <button class="text-button" type="submit">
                                            Annuler
                                        </button>
                                    </form>

                                <?php else: ?>

                                    —

                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                    <?php if (mysqli_num_rows($reservations) === 0): ?>
                        <tr>
                            <td colspan="6">
                                Aucune réservation trouvée.
                            </td>
                        </tr>
                    <?php endif; ?>

                </tbody>
            </table>
        </div>

    </section>

</main>

<?php require_once '../includes/footer.php'; ?>