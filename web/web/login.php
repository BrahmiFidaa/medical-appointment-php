<?php
// login.php - Page de connexion
session_start();
require_once 'config.php';

$error = '';

// Si l'utilisateur est déjà connecté, rediriger vers la page appropriée
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_type'] === 'patient') {
        header('Location: mes-rdv.php');
    } else {
        header('Location: medecin-rdv.php');
    }
    exit;
}

// Traitement du formulaire de connexion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $userType = $_POST['user_type'] ?? '';

    if (empty($email) || empty($password) || empty($userType)) {
        $error = "Tous les champs sont obligatoires";
    } else {
        if ($userType === 'patient') {
            $stmt = $pdo->prepare("SELECT * FROM patients WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            // Vérifier si l'utilisateur existe et si le mot de passe correspond
            if ($user) {
                // Vérification avec le mot de passe hashé
                if (isset($user['password']) && password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id_patient'];
                    $_SESSION['user_type'] = 'patient';
                    $_SESSION['user_name'] = $user['prenom'] . ' ' . $user['nom'];

                    if (isset($_SESSION['redirect_after_login'])) {
                        $redirect = $_SESSION['redirect_after_login'];
                        unset($_SESSION['redirect_after_login']);
                        header('Location: ' . $redirect);
                    } else {
                        header('Location: mes-rdv.php');
                    }
                    exit;
                }
                // Rétrocompatibilité avec 'demo' comme mot de passe pour test
                elseif ($password === 'demo') {
                    $_SESSION['user_id'] = $user['id_patient'];
                    $_SESSION['user_type'] = 'patient';
                    $_SESSION['user_name'] = $user['prenom'] . ' ' . $user['nom'];

                    if (isset($_SESSION['redirect_after_login'])) {
                        $redirect = $_SESSION['redirect_after_login'];
                        unset($_SESSION['redirect_after_login']);
                        header('Location: ' . $redirect);
                    } else {
                        header('Location: mes-rdv.php');
                    }
                    exit;
                }
            }
        } elseif ($userType === 'medecin') {
            $stmt = $pdo->prepare("SELECT * FROM medecins WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            // Vérifier si l'utilisateur existe et si le mot de passe correspond
            if ($user) {
                // Vérification avec le mot de passe hashé
                if (isset($user['password']) && password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id_medecin'];
                    $_SESSION['user_type'] = 'medecin';
                    $_SESSION['user_name'] = 'Dr. ' . $user['nom'];
                    header('Location: medecin-rdv.php');
                    exit;
                }
                // Rétrocompatibilité avec 'demo' comme mot de passe pour test
                elseif ($password === 'demo') {
                    $_SESSION['user_id'] = $user['id_medecin'];
                    $_SESSION['user_type'] = 'medecin';
                    $_SESSION['user_name'] = 'Dr. ' . $user['nom'];
                    header('Location: medecin-rdv.php');
                    exit;
                }
            }
        }

        $error = "Email ou mot de passe incorrect";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - MediRDV</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header>
    <div class="container">
        <h1>MediRDV</h1>
        <nav>
            <ul>
                <li><a href="index.php">Accueil</a></li>
                <li><a href="reservation.php">Prendre RDV</a></li>
                <li><a href="mes-rdv.php">Mes RDV</a></li>
                <li><a href="login.php" class="active">Connexion</a></li>
            </ul>
        </nav>
    </div>
</header>

<main class="container">
    <section class="form-container">
        <h2>Connexion</h2>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-group">
                <label for="user_type">Je suis:</label>
                <select id="user_type" name="user_type" required>
                    <option value="">Sélectionner</option>
                    <option value="patient">Patient</option>
                    <option value="medecin">Médecin</option>
                </select>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe:</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-primary">Se connecter</button>
        </form>

        <div class="form-footer">
            <p>Pas encore inscrit ? <a href="register.php">Créer un compte</a></p>
        </div>
    </section>
</main>

<footer>
    <div class="container">
        <p>&copy; 2025 MediRDV - Tous droits réservés</p>
    </div>
</footer>
</body>
</html>