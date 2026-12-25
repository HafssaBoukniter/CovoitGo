<?php
    $pageTitle = 'Rechercher un trajet';
    $activePage = 'search.php';
    require_once '../config/database.php';

    $departure_city = trim($_GET['departure_city'] ?? '');
    $arrival_city = trim($_GET['arrival_city'] ?? '');
    $date = $_GET['date'] ?? '';

    $result = null;

    if ($departure_city !== "" && $arrival_city !== "" && $date !== "") {

        $sql = "SELECT * FROM trips
                WHERE departure_city = ?
                AND arrival_city = ?
                AND date = ?
                ORDER BY time ASC";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $departure_city,
            $arrival_city,
            $date
        );

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
    }

    require_once '../includes/header.php';
?>

<main>

    <section class="container section">

        <div class="section-head">
            <div>
                <h1 class="page-title">Rechercher un trajet</h1>

                <p class="subtitle">
                    Trouvez votre prochain trajet.
                </p>
            </div>
        </div>


        <div class="search-wrap">

            <form class="search-form" action="" method="get">

                <div class="field">

                    <label for="departure_city">Départ</label>

                    <input
                        id="departure_city"
                        name="departure_city"
                        placeholder="Ex. Safi"
                        type="text"
                        value="<?= htmlspecialchars($departure_city) ?>"
                        required
                    >

                </div>

                <div class="field">

                    <label for="arrival_city">Arrivée</label>

                    <input
                        id="arrival_city"
                        name="arrival_city"
                        placeholder="Ex. Marrakech"
                        type="text"
                        value="<?= htmlspecialchars($arrival_city) ?>"
                        required
                    >

                </div>

                <div class="field">

                    <label for="search_date">Date</label>

                    <input
                        id="search_date"
                        name="date"
                        type="date"
                        value="<?= htmlspecialchars($date) ?>"
                        required
                    >

                </div>

                <button class="btn btn-primary" type="submit">
                    Rechercher
                </button>

                <a href="search.php" class="btn btn-outline">
                    Réinitialiser
                </a>

            </form>

        </div>

        <?php if ($result === null): ?>

            <div class="section">
                <h2>Où souhaitez-vous aller ?</h2>

                <p class="subtitle">
                    Renseignez vos critères pour trouver un trajet.
                </p>
            </div>

        <?php else: ?>

            <div class="section-head">

                <div>
                    <h2>Résultats de recherche</h2>

                    <p class="subtitle">
                        <?= mysqli_num_rows($result) ?> trajet(s) trouvé(s).
                    </p>
                </div>

            </div>

            <?php if (mysqli_num_rows($result) > 0): ?>

                <div class="table-panel">

                    <table>

                        <thead>
                            <tr>
                                <th>Trajet</th>
                                <th>Date</th>
                                <th>Heure</th>
                                <th>Places totales</th>
                                <th>Prix</th>
                                <th>Statut</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php while ($trip = mysqli_fetch_assoc($result)): ?>

                                <tr>

                                    <td>
                                        <?= htmlspecialchars($trip['departure_city']) ?>
                                        →
                                        <?= htmlspecialchars($trip['arrival_city']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($trip['date']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($trip['time']) ?>
                                    </td>

                                    <td>
                                        <?= $trip['total_seats'] ?>
                                    </td>

                                    <td>
                                        <?= $trip['price'] ?> DH
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($trip['status']) ?>
                                    </td>

                                    <td>
                                        <a href="details.php?id=<?= $trip['id'] ?>"
                                           class="text-link">
                                            Voir le trajet
                                        </a>
                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="section">

                    <h2>Aucun trajet trouvé.</h2>

                    <p class="subtitle">
                        Essayez de modifier vos critères de recherche.
                    </p>

                </div>

            <?php endif; ?>

        <?php endif; ?>

    </section>

</main>

<?php require_once '../includes/footer.php'; ?>