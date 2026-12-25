<?php
    require_once '../includes/auth.php';

    $pageTitle = 'Mes trajets';
    $activePage = 'mes-trajets.php';

    require_once '../config/database.php';

    $driver_id = $_SESSION['user_id'];

    $sql = "SELECT * FROM trips WHERE driver_id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $driver_id);
    mysqli_stmt_execute($stmt);

    $trips = mysqli_stmt_get_result($stmt);

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $trip_id = $_POST['id'];

        $sql = "DELETE FROM trips WHERE id = ?";
        $stmt = mysqli_prepare($conn,$sql);
        mysqli_stmt_bind_param($stmt,'i',$trip_id);
        mysqli_stmt_execute($stmt);

        header('Location: mes-trajets.php');
        exit;
    }

    require_once '../includes/header.php';
?>
<main>
    <section class="container section">
        <div class="section-head">
            <div>
                <h1 class="page-title">Mes trajets publiés</h1>
                <p class="subtitle">Gérez vos trajets et les réservations reçues.</p>
            </div>
            <a class="btn btn-primary" href="publier.php">Publier un trajet</a>
        </div>
        <div class="tabs">
            <a class="selected" href="mes-trajets.php">Mes trajets publiés</a>
        </div>
        <div class="table-panel">
            <table>
                <thead>
                    <tr>
                        <th>Trajet</th><th>Date</th><th>Places réservées</th><th>Prix</th><th>Statut</th><th>Actions</th>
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

                            <td><?= date('d/m/Y', strtotime($trip['date'])) ?></td>

                            <td>0 / <?= $trip['total_seats'] ?></td>

                            <td><?= $trip['price'] ?> DH</td>

                            <td>
                                <span class="status available">
                                    <?= htmlspecialchars(ucfirst($trip['status'])) ?>
                                </span>
                            </td>

                            <td>
                                <a href="update.php?id=<?= $trip["id"]?>" class="text-link">Modifier</a>
                                <form action="" method='POST' onsubmit="return confirm('Voulez-vous vraiment supprimer ce trajet ?')">
                                    <input name='id' type='hidden' value='<?= htmlspecialchars($trip['id']) ?>'>
                                    <button type="submit" class="text-button">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            </div>
            <h2 class="mt">Réservations reçues</h2>
            <div class="table-panel">
                <table>
                    <thead>
                        <tr>
                            <th>Passager</th><th>Trajet</th><th>Places</th><th>Statut</th><th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Hajar A.</td><td>Safi → Casablanca</td><td>2</td><td><span class="status pending">En attente</span></td><td><button class="text-button" type="button" data-preview>Confirmer</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
</main>
<?php require_once '../includes/footer.php'; ?>