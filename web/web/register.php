<?php
// register.php - Page d'inscription
session_start();
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $email = $_POST['email'] ?? '';
    $telephone = $_POST['telephone'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $user_type = $_POST['user_type'] ?? '';
    $specialite = $_POST['specialite'] ?? '';

    // Validation basique
    if (empty($nom) || empty($prenom) || empty($email) || empty($telephone) || empty($user_type) || empty($password) || empty($confirm_password)) {
        $error = "Tous les champs obligatoires doivent être remplis";
    } elseif ($password !== $confirm_password) {
        $error = "Les mots de passe ne correspondent pas";
    } elseif (strlen($password) < 6) {
        $error = "Le mot de passe doit contenir au moins 6 caractères";
    } else {
        try {
            // Hash du mot de passe pour sécurité
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            if ($user_type === 'patient') {
                // Vérifier si l'email existe déjà
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM patients WHERE email = ?");
                $stmt->execute([$email]);
                if ($stmt->fetchColumn() > 0) {
                    $error = "Cet email est déjà utilisé";
                } else {
                    // Insérer le nouveau patient avec mot de passe
                    $stmt = $pdo->prepare("INSERT INTO patients (nom, prenom, email, telephone, password) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$nom, $prenom, $email, $telephone, $hashed_password]);

                    $success = "Compte patient créé avec succès! Vous pouvez maintenant vous connecter.";
                }
            } elseif ($user_type === 'medecin') {
                if (empty($specialite)) {
                    $error = "La spécialité est obligatoire pour les médecins";
                } else {
                    // Vérifier si l'email existe déjà
                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM medecins WHERE email = ?");
                    $stmt->execute([$email]);
                    if ($stmt->fetchColumn() > 0) {
                        $error = "Cet email est déjà utilisé";
                    } else {
                        // Insérer le nouveau médecin avec mot de passe
                        $stmt = $pdo->prepare("INSERT INTO medecins (nom, prenom, specialite, email, telephone, password) VALUES (?, ?, ?, ?, ?, ?)");
                        $stmt->execute([$nom, $prenom, $specialite, $email, $telephone, $hashed_password]);

                        $success = "Compte médecin créé avec succès! Vous pouvez maintenant vous connecter.";
                    }
                }
            }
        } catch (PDOException $e) {
            $error = "Erreur lors de l'inscription: " . $e->getMessage();
        }
    }
}

// Liste des spécialités médicales
$specialites = [
    'Généraliste',
    'Cardiologue',
    'Dermatologue',
    'Ophtalmologue',
    'Pédiatre',
    'Gynécologue',
    'Psychiatre',
    'Neurologue',
    'Orthopédiste',
    'Gastro-entérologue',
    'ORL',
    'Dentiste',
    'Radiologue',
    'Pneumologue',
    'Endocrinologue'
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - MediRDV</title>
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
                <li><a href="login.php">Connexion</a></li>
            </ul>
        </nav>
    </div>
</header>

<main class="container">
    <section class="form-container">
        <h2>Inscription</h2>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
            <p class="text-center">
                <a href="login.php" class="btn btn-primary">Se connecter</a>
            </p>
        <?php else: ?>

            <form method="post" action="" id="registrationForm">
                <div class="form-group">
                    <label for="user_type">Je suis:</label>
                    <select id="user_type" name="user_type" required>
                        <option value="">Sélectionner</option>
                        <option value="patient">Patient</option>
                        <option value="medecin">Médecin</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="nom">Nom:</label>
                    <input type="text" id="nom" name="nom" required>
                </div>

                <div class="form-group">
                    <label for="prenom">Prénom:</label>
                    <input type="text" id="prenom" name="prenom" required>
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="telephone">Téléphone:</label>
                    <input type="tel" id="telephone" name="telephone" required>
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe:</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirmer le mot de passe:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>

                <div class="form-group specialite-group" style="display: none;">
                    <label for="specialite">Spécialité médicale:</label>
                    <select id="specialite" name="specialite">
                        <option value="">Sélectionner une spécialité</option>
                        <?php foreach ($specialites as $specialite): ?>
                            <option value="<?php echo $specialite; ?>"><?php echo $specialite; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">S'inscrire</button>
            </form>

            <div class="form-footer">
                <p>Déjà inscrit ? <a href="login.php">Se connecter</a></p>
            </div>

            <script>
                // Afficher/masquer le champ de spécialité en fonction du type d'utilisateur
                document.getElementById('user_type').addEventListener('change', function() {
                    const specialiteGroup = document.querySelector('.specialite-group');
                    const specialiteSelect = document.getElementById('specialite');

                    if (this.value === 'medecin') {
                        specialiteGroup.style.display = 'block';
                        specialiteSelect.required = true;
                    } else {
                        specialiteGroup.style.display = 'none';
                        specialiteSelect.required = false;
                    }
                });
            </script>
        <?php endif; ?>
    </section>
</main>

<footer>
    <div class="container">
        <p>&copy; 2025 MediRDV - Tous droits réservés</p>
    </div>
</footer>
</body>
</html>