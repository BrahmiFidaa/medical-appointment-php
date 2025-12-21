<?php
// reservation.php - Page de réservation
session_start();
require_once 'config.php';

// Redirection si non connecté
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'patient') {
    $_SESSION['redirect_after_login'] = 'reservation.php';
    header('Location: login.php');
    exit;
}

// Récupérer la liste des spécialités
$stmt = $pdo->query("SELECT DISTINCT specialite FROM medecins ORDER BY specialite");
$specialites = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Variables pour afficher les médecins et les créneaux
$medecins = [];
$selectedMedecin = null;
$creneaux = [];

// Si une spécialité est sélectionnée
if (isset($_GET['specialite'])) {
    $stmt = $pdo->prepare("SELECT * FROM medecins WHERE specialite = ? ORDER BY nom");
    $stmt->execute([$_GET['specialite']]);
    $medecins = $stmt->fetchAll();
}

// Si un médecin est sélectionné
if (isset($_GET['medecin'])) {
    $stmt = $pdo->prepare("SELECT * FROM medecins WHERE id_medecin = ?");
    $stmt->execute([$_GET['medecin']]);
    $selectedMedecin = $stmt->fetch();
    
    if ($selectedMedecin) {
        // Générer des créneaux disponibles pour les 7 prochains jours
        // Dans un cas réel, ces créneaux seraient filtrés selon les disponibilités du médecin
        $creneaux = [];
        for ($i = 1; $i <= 7; $i++) {
            $jour = date('Y-m-d', strtotime("+$i day"));
            for ($h = 9; $h < 17; $h++) {
                $heure = sprintf("%02d:00", $h);
                
                // Vérifier si le créneau est déjà réservé
                $stmt = $pdo->prepare("SELECT * FROM rendezvous WHERE id_medecin = ? AND date_rdv = ? AND heure = ? AND statut <> 'annulé'");
                $stmt->execute([$selectedMedecin['id_medecin'], $jour, $heure]);
                $existingRdv = $stmt->fetch();
                
                if (!$existingRdv) {
                    $creneaux[] = [
                        'date' => $jour,
                        'heure' => $heure,
                        'date_formatted' => strftime('%A %d %B', strtotime($jour)),
                    ];
                }
            }
        }
    }
}

// Traitement du formulaire de réservation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reserver'])) {
    $id_medecin = $_POST['id_medecin'];
    $date_rdv = $_POST['date_rdv'];
    $heure = $_POST['heure'];
    $id_patient = $_SESSION['user_id'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO rendezvous (id_patient, id_medecin, date_rdv, heure, statut) VALUES (?, ?, ?, ?, 'confirmé')");
        $stmt->execute([$id_patient, $id_medecin, $date_rdv, $heure]);
        
        $success = "Votre rendez-vous a été réservé avec succès!";
        // Redirection vers la page des rendez-vous
        header('Location: mes-rdv.php?success=1');
        exit;
    } catch (PDOException $e) {
        $error = "Erreur lors de la réservation: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation - MediRDV</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>MediRDV</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="reservation.php" class="active">Prendre RDV</a></li>
                    <li><a href="mes-rdv.php">Mes RDV</a></li>
                    <li><a href="logout.php">Déconnexion</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <h2>Prendre rendez-vous</h2>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <div class="reservation-container">
            <!-- Étape 1: Sélection de la spécialité -->
            <section class="reservation-step">
                <h3>1. Choisissez une spécialité</h3>
                <div class="specialites-grid">
                    <?php foreach ($specialites as $specialite): ?>
                        <a href="?specialite=<?php echo urlencode($specialite); ?>" class="specialite-card <?php echo (isset($_GET['specialite']) && $_GET['specialite'] === $specialite) ? 'active' : ''; ?>">
                            <?php echo htmlspecialchars($specialite); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
            
            <!-- Étape 2: Sélection du médecin -->
            <?php if (!empty($medecins)): ?>
            <section class="reservation-step">
                <h3>2. Choisissez un médecin</h3>
                <div class="medecins-grid">
                    <?php foreach ($medecins as $medecin): ?>
                        <a href="?specialite=<?php echo urlencode($_GET['specialite']); ?>&medecin=<?php echo $medecin['id_medecin']; ?>" class="medecin-card <?php echo (isset($_GET['medecin']) && $_GET['medecin'] == $medecin['id_medecin']) ? 'active' : ''; ?>">
                            <h4>Dr. <?php echo htmlspecialchars($medecin['nom']); ?></h4>
                            <p><?php echo htmlspecialchars($medecin['specialite']); ?></p>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>
            
            <!-- Étape 3: Sélection du créneau -->
            <?php if ($selectedMedecin && !empty($creneaux)): ?>
            <section class="reservation-step">
                <h3>3. Choisissez un créneau</h3>
                <div class="creneaux-container">
                    <?php
                    $currentDate = null;
                    foreach ($creneaux as $creneau):
                        if ($currentDate !== $creneau['date']):
                            if ($currentDate !== null) {
                                echo '</div>'; // Fermer la div des heures précédentes
                            }
                            $currentDate = $creneau['date'];
                    ?>
                        <div class="jour-creneaux">
                            <h4><?php echo $creneau['date_formatted']; ?></h4>
                            <div class="heures-grid">
                    <?php endif; ?>
                                <form method="post" action="" class="creneau-form">
                                    <input type="hidden" name="id_medecin" value="<?php echo $selectedMedecin['id_medecin']; ?>">
                                    <input type="hidden" name="date_rdv" value="<?php echo $creneau['date']; ?>">
                                    <input type="hidden" name="heure" value="<?php echo $creneau['heure']; ?>">
                                    <button type="submit" name="reserver" class="btn-creneau"><?php echo $creneau['heure']; ?></button>
                                </form>
                    <?php
                    endforeach;
                    if ($currentDate !== null) {
                        echo '</div></div>'; // Fermer la dernière div des heures et des jours
                    }
                    ?>
                </div>
            </section>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 MediRDV - Tous droits réservés</p>
        </div>
    </footer>
</body>
</html>