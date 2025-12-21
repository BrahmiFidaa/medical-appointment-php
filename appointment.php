<?php 
require_once 'config.php';

// Get specialties from database
$conn = getDbConnection();
$specialtiesQuery = "SELECT DISTINCT specialite FROM medecins";
$specialtiesResult = $conn->query($specialtiesQuery);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_patient = $_POST['id_patient'] ?? null;
    $id_medecin = $_POST['id_medecin'];
    $date_rdv = $_POST['date_rdv'];
    $heure = $_POST['heure'];
    $statut = 'Confirmé';
    
    // Check if patient exists or create new
    if (!$id_patient) {
        $stmt = $conn->prepare("INSERT INTO patients (nom, prenom, email, telephone) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['telephone']);
        $stmt->execute();
        $id_patient = $stmt->insert_id;
        $stmt->close();
    }
    
    // Insert appointment
    $stmt = $conn->prepare("INSERT INTO rendezvous (id_patient, id_medecin, date_rdv, heure, statut) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iisss", $id_patient, $id_medecin, $date_rdv, $heure, $statut);
    
    if ($stmt->execute()) {
        $success = "Rendez-vous confirmé! Vous recevrez un email de confirmation.";
    } else {
        $error = "Erreur lors de la prise de rendez-vous: " . $conn->error;
    }
    
    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prendre Rendez-vous - MediBook</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>MediBook</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="appointment.php" class="active">Prendre Rendez-vous</a></li>
                    <li><a href="my-appointments.php">Mes Rendez-vous</a></li>
                    <li><a href="admin.php">Espace Médecin</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <h2>Prendre un rendez-vous</h2>
        
        <?php if (isset($success)): ?>
            <div class="alert success">
                <?php echo $success; ?>
            </div>
        <?php elseif (isset($error)): ?>
            <div class="alert error">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form id="appointment-form" method="POST">
            <div class="form-group">
                <label for="specialty">Spécialité médicale:</label>
                <select id="specialty" required>
                    <option value="">-- Sélectionnez une spécialité --</option>
                    <?php while ($row = $specialtiesResult->fetch_assoc()): ?>
                        <option value="<?php echo htmlspecialchars($row['specialite']); ?>">
                            <?php echo htmlspecialchars($row['specialite']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="id_medecin">Médecin:</label>
                <select id="id_medecin" name="id_medecin" required disabled>
                    <option value="">-- Sélectionnez d'abord une spécialité --</option>
                </select>
            </div>

            <div class="form-group">
                <label for="date_rdv">Date:</label>
                <input type="date" id="date_rdv" name="date_rdv" required min="<?php echo date('Y-m-d'); ?>">
            </div>

            <div class="form-group">
                <label for="heure">Heure:</label>
                <select id="heure" name="heure" required disabled>
                    <option value="">-- Sélectionnez d'abord une date --</option>
                </select>
            </div>

            <div class="form-group">
                <label for="prenom">Prénom:</label>
                <input type="text" id="prenom" name="prenom" required>
            </div>

            <div class="form-group">
                <label for="nom">Nom:</label>
                <input type="text" id="nom" name="nom" required>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="telephone">Téléphone:</label>
                <input type="tel" id="telephone" name="telephone" required>
            </div>

            <button type="submit" class="btn">Confirmer le rendez-vous</button>
        </form>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> MediBook. Tous droits réservés.</p>
        </div>
    </footer>

    <script src="js/appointment.js"></script>
</body>
</html>