<?php
    session_start();
    $pageTitle = 'Publier un trajet';
    $activePage = 'publier.php';
    require_once '../config/database.php';

    if (($_SESSION['type'] ?? '') !== 'driver') {
        header('Location: ../index.php');
        exit;
    }

    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }

    $erreur = "";

    if($_SERVER["REQUEST_METHOD"] === 'POST'){
        $departure_city = trim($_POST["departure_city"] ?? '');
        $arrival_city = trim($_POST["arrival_city"] ?? '');
        $date = trim($_POST["date"] ?? '');
        $time = trim($_POST["time"] ?? '');
        $price = trim($_POST["price"] ?? '');
        $total_seats = trim($_POST["total_seats"] ?? '');
        $status = 'disponible';
        $driver_id = $_SESSION["user_id"];

        if($departure_city === "" || $arrival_city === "" || $date === "" || $time === "" || $price === "" || $total_seats === ""){
            $erreur = "Veuillez remplir tous les champs.";
        }elseif (!is_numeric($price) || $price <= 0 || !filter_var($total_seats, FILTER_VALIDATE_INT) || $total_seats <= 0) {
            $erreur = "Le prix et le nombre de places doivent être valides.";
        }else{
            $sql = "INSERT INTO trips (departure_city, arrival_city, date, time,price, total_seats, status, driver_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn,$sql);
            mysqli_stmt_bind_param(
                $stmt,
                'ssssdisi',
                $departure_city,
                $arrival_city,
                $date,
                $time,
                $price,
                $total_seats,
                $status,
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
        <h1 class="page-title">Publier un trajet</h1>
        <p class="subtitle">Renseignez les informations de votre trajet.</p>
        <?php if ($erreur !== ""): ?>
            <p><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>
        <form class="panel form-grid" action="" method="POST">
            <div class="field">
                <label for="departure">Ville de départ</label>
                <input id="departure" name="departure_city" placeholder="Ex. Safi" type="text">
            </div>
            <div class="field">
                <label for="arrival">Ville d’arrivée</label>
                <input id="arrival" name="arrival_city" placeholder="Ex. Marrakech" type="text">
            </div>
            <div class="field">
                <label for="date">Date</label>
                <input id="date" name="date" type="date">
            </div>
            <div class="field">
                <label for="time">Heure</label>
                <input id="time" name="time" type="time">
            </div>
            <div class="field">
                <label for="price">Prix par place (DH)</label>
                <input id="price" name="price" type="number"
                    placeholder="75">
                </div>
            <div class="field">
                <label for="seats">Nombre de places</label>
                <input id="seats" name="total_seats" type="number" 
                    placeholder="3">
                </div>
            <div class="form-actions full">
                <a class="btn btn-outline" href="mes-trajets.php">Mes trajets</a>
                <button class="btn btn-primary" type="submit">Publier</button>
            </div>
        </form>
    </section>
</main>
<?php require_once '../includes/footer.php'; ?>