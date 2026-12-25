<?php
    $pageTitle = 'Inscription';
    $activePage = 'signup.php';

    require_once '../config/database.php';

    $message = "";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $_name = trim($_POST["name"] ?? "");
        $_email = trim($_POST["email"] ?? "");
        $_phone = trim($_POST["phone"] ?? "");
        $_password = $_POST["password"] ?? "";
        $_type = $_POST["type"] ?? "";

        if (empty($_name) || empty($_email) || empty($_phone) || empty($_password) || empty($_type)) {
            $message = "Veuillez remplir tous les champs.";
        } elseif (!filter_var($_email, FILTER_VALIDATE_EMAIL)) {
            $message = "Adresse email invalide.";
        } elseif (!in_array($_type, ["passenger", "driver"], true)) {
            $message = "Type de profil invalide.";
        } else {
            $sql = "SELECT id FROM users WHERE email = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "s", $_email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) > 0) {
                $message = "Cet email est déjà utilisé.";
            } else {
                $hashedPassword = password_hash($_password,PASSWORD_DEFAULT);
                $sql = "INSERT INTO users (name, email, phone, password, type)
                    VALUES (?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param(
                    $stmt,
                    "sssss",
                    $_name,
                    $_email,
                    $_phone,
                    $hashedPassword,
                    $_type
                );

                if (mysqli_stmt_execute($stmt)) {
                    $message = "Compte créé avec succès !";
                } else {
                    $message = "Erreur lors de l'inscription.";
                }
            }
        }
    }

    require_once '../includes/header.php';
?>

<main>
    <section class="container section auth">
        <h1>Inscription</h1>
        <?php if ($message !== ""): ?>
            <p><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form class="panel auth-panel" action="" method="POST">

            <h1 class="page-title">Inscription</h1>
            <p class="subtitle">Créez votre compte CovoitGo.</p>

            <div class="field">
                <label for="name">Nom complet</label>
                <input id="name" name="name" type="text"
                    placeholder="Votre nom">
            </div>

            <div class="field">
                <label for="email">Adresse e-mail</label>
                <input id="email" name="email" type="text"
                    placeholder="vous@exemple.com">
            </div>

            <div class="field">
                <label for="phone">Téléphone</label>
                <input id="phone" name="phone" type="tel"
                    placeholder="06 00 00 00 00">
            </div>

            <div class="field">
                <label for="password">Mot de passe</label>
                <input id="password" name="password" type="password"
                    placeholder="Votre mot de passe">
            </div>

            <div class="field">
                <label for="type">Type de profil</label>
                <select id="type" name="type">
                    <option value="">Choisissez votre profil</option>
                    <option value="driver">Conducteur</option>
                    <option value="passenger">Passager</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Créer mon compte
            </button>

            <p class="auth-bottom">
                Déjà un compte ?
                <a class="text-link" href="login.php">Se connecter</a>
            </p>

        </form>
    </section>

</main>

<?php require_once '../includes/footer.php'; ?>