<?php
// mes-rdv.php - Page de gestion des rendez-vous pour les patients
session_start();
require_once 'config.php';

// Redirection si non connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$user_type = $_SESSION['user_type'];
$rdvs = [];
$success_message = '';

// Afficher le message de succès pour la réservation
if (isset($_GET['success']) && $_GET['success'] == '1') {
    $success_message = "Votre rendez-vous a été réservé avec succès!";
}

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['annuler_rdv']) && isset($_POST['id_rdv'])) {
        $id_rdv = $_POST['id_rdv'];

        // Vérifier que le RDV appartient bien à l'utilisateur
        $stmt = $pdo->prepare("SELECT * FROM rendezvous WHERE id_rdv = ? AND id_patient = ?");
        $stmt->execute([$id_rdv, $user_id]);
        $rdv = $stmt->fetch();

        if ($rdv) {
            // Annuler le RDV
            $stmt = $pdo->prepare("UPDATE rendezvous SET statut = 'annulé' WHERE id_rdv = ?");
            $stmt->execute([$id_rdv]);
            $success_message = "Le rendez-vous a été annulé avec succès.";
        }
    }
}

// Récupérer les rendez-vous de l'utilisateur
if ($user_type === 'patient') {
    $stmt = $pdo->prepare("
        SELECT r.*, m.nom as medecin_nom, m.specialite 
        FROM rendezvous r 
        JOIN medecins m ON r.id_medecin = m.id_medecin 
        WHERE r.id_patient = ? 
        ORDER BY r.date_rdv, r.heure
    ");
    $stmt->execute([$user_id]);
    $rdvs = $stmt->fetchAll();
} elseif ($user_type === 'medecin') {
    // Rediriger vers la page médecin appropriée
    header('Location: medecin-rdv.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Rendez-vous - MediRDV</title>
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
                <li><a href="mes-rdv.php" class="active">Mes RDV</a></li>
                <li><a href="logout.php">Déconnexion</a></li>
            </ul>
        </nav>
    </div>
</header>

<main class="container">
    <h2>Mes Rendez-vous</h2>

    <?php if ($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <?php if (empty($rdvs)): ?>
        <div class="empty-state">
            <p>Vous n'avez pas encore de rendez-vous.</p>
            <a href="reservation.php" class="btn btn-primary">Prendre un rendez-vous</a>
        </div>
    <?php else: ?>
        <div class="rdv-cards">
            <?php foreach ($rdvs as $rdv): ?>
                <div class="rdv-card <?php echo $rdv['statut']; ?>">
                    <div class="rdv-date">
                        <?php
                        $date = new DateTime($rdv['date_rdv']);
                        echo $date->format('d/m/Y');
                        ?>
                    </div>
                    <div class="rdv-time"><?php echo $rdv['heure']; ?></div>
                    <div class="rdv-doctor">Dr. <?php echo htmlspecialchars($rdv['medecin_nom']); ?></div>
                    <div class="rdv-specialty"><?php echo htmlspecialchars($rdv['specialite']); ?></div>
                    <div class="rdv-status"><?php echo ucfirst($rdv['statut']); ?></div>

                    <?php if ($rdv['statut'] === 'confirmé'): ?>
                        <form method="post" action="" onsubmit="return confirm('Êtes-vous sûr de vouloir annuler ce rendez-vous?');">
                            <input type="hidden" name="id_rdv" value="<?php echo $rdv['id_rdv']; ?>">
                            <button type="submit" name="annuler_rdv" class="btn btn-danger">Annuler</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<footer>
    <div class="container">
        <p>&copy; 2025 MediRDV - Tous droits réservés</p>
    </div>
</footer>
</body>
</html>