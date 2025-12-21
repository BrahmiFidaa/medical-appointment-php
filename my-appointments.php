<?php 
require_once 'config.php';

// In a real app, you would have patient authentication
// For demo, we'll use a GET parameter or form to find patient appointments
$patientEmail = $_GET['email'] ?? '';
$appointments = [];

if ($patientEmail) {
    $conn = getDbConnection();
    
    // Find patient by email
    $stmt = $conn->prepare("SELECT id_patient FROM patients WHERE email = ?");
    $stmt->bind_param("s", $patientEmail);
    $stmt->execute();
    $result = $stmt->get_result();
    $patient = $result->fetch_assoc();
    $stmt->close();
    
    if ($patient) {
        // Get patient appointments
        $query = "SELECT r.id_rdv, r.date_rdv, r.heure, r.statut, 
                  m.nom AS medecin_nom, m.specialite 
                  FROM rendezvous r
                  JOIN medecins m ON r.id_medecin = m.id_medecin
                  WHERE r.id_patient = ? AND r.date_rdv >= CURDATE()
                  ORDER BY r.date_rdv, r.heure";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $patient['id_patient']);
        $stmt->execute();
        $result = $stmt->get_result();
        $appointments = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    }
    
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Rendez-vous - MediBook</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>MediBook</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="appointment.php">Prendre Rendez-vous</a></li>
                    <li><a href="my-appointments.php" class="active">Mes Rendez-vous</a></li>
                    <li><a href="admin.php">Espace Médecin</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <h2>Mes Rendez-vous</h2>
        
        <form method="GET" class="search-form">
            <div class="form-group">
                <label for="email">Entrez votre email pour voir vos rendez-vous:</label>
                <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($patientEmail); ?>">
                <button type="submit" class="btn">Rechercher</button>
            </div>
        </form>
        
        <div class="appointments-list">
            <?php if (!empty($appointments)): ?>
                <?php foreach ($appointments as $appointment): ?>
                    <div class="appointment-card">
                        <h3>Dr. <?php echo htmlspecialchars($appointment['medecin_nom']); ?> - <?php echo htmlspecialchars($appointment['specialite']); ?></h3>
                        <p><strong>Date:</strong> <?php echo date('d/m/Y', strtotime($appointment['date_rdv'])); ?></p>
                        <p><strong>Heure:</strong> <?php echo htmlspecialchars($appointment['heure']); ?></p>
                        <p><strong>Statut:</strong> <?php echo htmlspecialchars($appointment['statut']); ?></p>
                        <button class="btn cancel-btn" data-id="<?php echo $appointment['id_rdv']; ?>">Annuler</button>
                    </div>
                <?php endforeach; ?>
            <?php elseif ($patientEmail): ?>
                <div id="no-appointments">
                    <p>Vous n'avez aucun rendez-vous programmé.</p>
                    <a href="appointment.php" class="btn">Prendre un rendez-vous</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> MediBook. Tous droits réservés.</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>