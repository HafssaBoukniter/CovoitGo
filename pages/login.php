<?php
    session_start();

    $pageTitle = 'Connexion';
    $activePage = 'login.php';

    require_once '../config/database.php';

    $message = "";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $_email = trim($_POST["email"] ?? "");
        $_password = $_POST["password"] ?? "";

        if (empty($_email) || empty($_password)) {

            $message = "Veuillez remplir tous les champs.";

        } else {
            $sql = "SELECT id, email, password, type
                    FROM users WHERE email = ?";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "s",
                $_email
            );

            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) > 0) {

                $user = mysqli_fetch_assoc($result);

                if (password_verify($_password, $user["password"])) {

                    session_regenerate_id(true);

                    $_SESSION["user_id"] = $user["id"];
                    $_SESSION["email"] = $user["email"];
                    $_SESSION["type"] = $user["type"];

                    header("Location: ../index.php");
                    exit();

                } else {

                    $message = "Email ou mot de passe incorrect.";
                }

            } else {

                $message = "Email ou mot de passe incorrect.";
            }
        }
    }

    require_once '../includes/header.php';
?>

<main>
    <section class="container section auth">
        <h1>Connexion</h1>

        <?php if (!empty($message)): ?>
            <p style="color: red;">
                <?= htmlspecialchars($message) ?>
            </p>
        <?php endif; ?>

        <form class="panel auth-panel" method="POST" action="">

            <h1 class="page-title">Connexion</h1>
            <p class="subtitle">Accédez à votre compte CovoitGo.</p>

            <div class="field">
                <label for="email">Adresse e-mail</label>
                <input id="email" name="email" type="email"
                    placeholder="vous@exemple.com">
            </div>

            <div class="field">
                <label for="password">Mot de passe</label>
                <input id="password" name="password" type="password"
                    placeholder="Votre mot de passe">
            </div>

            <button class="btn btn-primary btn-block" type="submit">
                Se connecter
            </button>

            <p class="auth-bottom">
                Pas encore de compte ?
                <a class="text-link" href="signup.php">S'inscrire</a>
            </p>

        </form>

    </section>
</main>

<?php require_once '../includes/footer.php'; ?>