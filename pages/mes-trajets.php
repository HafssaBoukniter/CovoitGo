<?php
    require_once '../includes/auth.php';

    if ($_SESSION['type'] !== 'driver') {
        header('Location: ../index.php');
        exit;
    }

    $pageTitle = 'Mes trajets';
    $activePage = 'mes-trajets.php';

    require_once '../config/database.php';

    $driver_id = $_SESSION['user_id'];
    $erreur = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $action = $_POST['action'] ?? '';
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($action === 'delete' && $id) {

            try {
                $sql = "DELETE FROM trips WHERE id = ? AND driver_id = ?";

                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, 'ii', $id, $driver_id);
                mysqli_stmt_execute($stmt);

                header('Location: mes-trajets.php');
                exit;

            } catch (mysqli_sql_exception $e) {

                if ($e->getCode() === 1451) {
                    $erreur = "Impossible de supprimer ce trajet car il contient des réservations.";
                } else {
                    $erreur = "Erreur lors de la suppression.";
                }
            }
        }

        if ($action === 'confirm' && $id) {

            mysqli_begin_transaction($conn);

            try {

                $sql = "SELECT reservations.seats,
                               reservations.trip_id,
                               trips.total_seats
                        FROM reservations
                        INNER JOIN trips ON reservations.trip_id = trips.id
                        WHERE reservations.id = ?
                        AND trips.driver_id = ?
                        AND reservations.status = 'pending'
                        FOR UPDATE";

                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, 'ii', $id, $driver_id);
                mysqli_stmt_execute($stmt);

                $result = mysqli_stmt_get_result($stmt);
                $reservation = mysqli_fetch_assoc($result);

                if (!$reservation) {
                    throw new Exception("Réservation introuvable.");
                }

                $trip_id = $reservation['trip_id'];

                $sql = "SELECT COALESCE(SUM(seats), 0) AS reserved_seats
                        FROM reservations
                        WHERE trip_id = ?
                        AND status = 'confirmed'";

                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, 'i', $trip_id);
                mysqli_stmt_execute($stmt);

                $result = mysqli_stmt_get_result($stmt);
                $data = mysqli_fetch_assoc($result);

                $reserved_seats = $data['reserved_seats'];

                $remaining_seats = $reservation['total_seats'] - $reserved_seats;

                if ($reservation['seats'] > $remaining_seats) {
                    throw new Exception("Places disponibles insuffisantes.");
                }

                $sql = "UPDATE reservations
                        SET status = 'confirmed'
                        WHERE id = ?";

                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, 'i', $id);
                mysqli_stmt_execute($stmt);

                if ($reservation['seats'] == $remaining_seats) {

                    $sql = "UPDATE trips
                            SET status = 'complet'
                            WHERE id = ?";

                    $stmt = mysqli_prepare($conn, $sql);
                    mysqli_stmt_bind_param($stmt, 'i', $trip_id);
                    mysqli_stmt_execute($stmt);
                }

                mysqli_commit($conn);

                header('Location: mes-trajets.php');
                exit;

            } catch (Throwable $e) {

                mysqli_rollback($conn);
                $erreur = "Impossible de confirmer la réservation.";
            }
        }
    }

    $sql = "SELECT trips.*,
                   COALESCE(SUM(reservations.seats), 0) AS reserved_seats
            FROM trips
            LEFT JOIN reservations
            ON trips.id = reservations.trip_id
            AND reservations.status = 'confirmed'
            WHERE trips.driver_id = ?
            GROUP BY trips.id";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $driver_id);
    mysqli_stmt_execute($stmt);

    $trips = mysqli_stmt_get_result($stmt);

    $sql = "SELECT reservations.*,
                   users.name AS passenger_name,
                   trips.departure_city,
                   trips.arrival_city
            FROM reservations
            INNER JOIN users ON reservations.passenger_id = users.id
            INNER JOIN trips ON reservations.trip_id = trips.id
            WHERE trips.driver_id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $driver_id);
    mysqli_stmt_execute($stmt);

    $reservations = mysqli_stmt_get_result($stmt);

    require_once '../includes/header.php';
?>

<main>
    <section class="container section">

        <div class="section-head">
            <div>
                <h1 class="page-title">Mes trajets publiés</h1>
                <p class="subtitle">
                    Gérez vos trajets et les réservations reçues.
                </p>
            </div>

            <a class="btn btn-primary" href="publier.php">
                Publier un trajet
            </a>
        </div>

        <div class="tabs">
            <a class="selected" href="mes-trajets.php">
                Mes trajets publiés
            </a>
        </div>

        <?php if ($erreur): ?>
            <p class="error">
                <?= htmlspecialchars($erreur) ?>
            </p>
        <?php endif; ?>

        <div class="table-panel">
            <table>
                <thead>
                    <tr>
                        <th>Trajet</th>
                        <th>Date</th>
                        <th>Places réservées</th>
                        <th>Prix</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php while ($trip = mysqli_fetch_assoc($trips)): ?>

                        <tr>
                            <td>
                                <strong>
                                    <?= htmlspecialchars($trip['departure_city']) ?>
                                    →
                                    <?= htmlspecialchars($trip['arrival_city']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= $trip['date'] ?>
                            </td>

                            <td>
                                <?= $trip['reserved_seats'] ?> /
                                <?= $trip['total_seats'] ?>
                            </td>

                            <td><?= $trip['price'] ?> DH</td>

                            <td>
                                <span class="status <?= $trip['status'] === 'disponible' ? 'available' : 'complete' ?>">
                                    <?= htmlspecialchars(ucfirst($trip['status'])) ?>
                                </span>
                            </td>

                            <td>
                                <a href="update.php?id=<?= $trip['id'] ?>"
                                   class="text-link">
                                    Modifier
                                </a>

                                <form action="" method="POST"
                                      style="display: inline;"
                                      onsubmit="return confirm('Voulez-vous vraiment supprimer ce trajet ?')">

                                    <input type="hidden" name="action"
                                           value="delete">

                                    <input type="hidden" name="id"
                                           value="<?= $trip['id'] ?>">

                                    <button type="submit" class="text-button">
                                        Supprimer
                                    </button>

                                </form>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                    <?php if (mysqli_num_rows($trips) === 0): ?>

                        <tr>
                            <td colspan="6">Aucun trajet publié.</td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>
        </div>

        <h2 class="mt">Réservations reçues</h2>

        <div class="table-panel">
            <table>
                <thead>
                    <tr>
                        <th>Passager</th>
                        <th>Trajet</th>
                        <th>Places</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php while ($reservation = mysqli_fetch_assoc($reservations)): ?>

                        <tr>
                            <td>
                                <?= htmlspecialchars($reservation['passenger_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($reservation['departure_city']) ?>
                                →
                                <?= htmlspecialchars($reservation['arrival_city']) ?>
                            </td>

                            <td><?= $reservation['seats'] ?></td>

                            <td>

                                <?php if ($reservation['status'] === 'pending'): ?>

                                    <span class="status pending">
                                        En attente
                                    </span>

                                <?php elseif ($reservation['status'] === 'confirmed'): ?>

                                    <span class="status available">
                                        Confirmée
                                    </span>

                                <?php elseif ($reservation['status'] === 'cancelled'): ?>

                                    <span class="status">
                                        Annulée
                                    </span>

                                <?php elseif ($reservation['status'] === 'completed'): ?>

                                    <span class="status complete">
                                        Terminée
                                    </span>

                                <?php else: ?>

                                    <?= htmlspecialchars($reservation['status']) ?>

                                <?php endif; ?>

                            </td>

                            <td>

                                <?php if ($reservation['status'] === 'pending'): ?>

                                    <form action="" method="POST"
                                          style="display: inline;"
                                          onsubmit="return confirm('Voulez-vous confirmer cette réservation ?')">

                                        <input type="hidden" name="action"
                                               value="confirm">

                                        <input type="hidden" name="id"
                                               value="<?= $reservation['id'] ?>">

                                        <button class="text-button" type="submit">
                                            Confirmer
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
                            <td colspan="5">Aucune réservation reçue.</td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>
        </div>

    </section>
</main>

<?php require_once '../includes/footer.php'; ?>