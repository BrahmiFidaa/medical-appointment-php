<?php 
require_once 'config.php';

// In a real app, you would have doctor authentication
// For demo, we'll use a GET parameter to select doctor
$doctorId = $_GET['id'] ?? 1;
$doctor = [];
$appointments = [];
$availability = [];

$conn = getDbConnection();

// Get doctor info
$stmt = $conn->prepare("SELECT * FROM medecins WHERE id_medecin = ?");
$stmt->bind_param("i", $doctorId);
$stmt->execute();
$result = $stmt->get_result();
$doctor = $result->fetch_assoc();
$stmt->close();

if ($doctor) {
    // Get doctor appointments
    $query = "SELECT r.id_rdv, r.date_rdv, r.heure, r.statut, 
              p.nom AS patient_nom, p.prenom AS patient_prenom, p.telephone
              FROM rendezvous r
              JOIN patients p ON r.id_patient = p.id_patient
              WHERE r.id_medecin = ? AND r.date_rdv >= CURDATE()
              ORDER BY r.date_rdv, r.heure";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $doctorId);
    $stmt->execute();
    $result = $stmt->get_result();
    $appointments = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    // Handle availability update
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['date'])) {
        // In a real app, you would update the doctor's availability
        $date = $_POST['date'];
        $slots = $_POST['slots'] ?? [];
        
        // This would update a separate availability table in a real app
        $success = "Disponibilités enregistrées pour le " . htmlspecialchars($date);
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Médecin - MediBook</title>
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
                    <li><a href="my-appointments.php">Mes Rendez-vous</a></li>
                    <li><a href="admin.php" class="active">Espace Médecin</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <h2>Espace Médecin</h2>
        <?php if ($doctor): ?>
            <h3>Bienvenue, Dr. <?php echo htmlspecialchars($doctor['nom']); ?> (<?php echo htmlspecialchars($doctor['specialite']); ?>)</h3>
            
            <div class="admin-actions">
                <button id="view-appointments" class="btn">Voir mes rendez-vous</button>
                <button id="manage-availability" class="btn">Gérer mes disponibilités</button>
            </div>

            <section id="appointments-section">
                <h3>Mes rendez-vous à venir</h3>
                <?php if (!empty($appointments)): ?>
                    <table id="appointments-table">
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Date</th>
                                <th>Heure</th>
                                <th>Téléphone</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($appointments as $appointment): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($appointment['patient_prenom'] . ' ' . $appointment['patient_nom']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($appointment['date_rdv'])); ?></td>
                                    <td><?php echo htmlspecialchars($appointment['heure']); ?></td>
                                    <td><?php echo htmlspecialchars($appointment['telephone']); ?></td>
                                    <td><?php echo htmlspecialchars($appointment['statut']); ?></td>
                                    <td>
                                        <button class="btn" data-id="<?php echo $appointment['id_rdv']; ?>">Modifier</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>Aucun rendez-vous à venir.</p>
                <?php endif; ?>
            </section>

            <section id="availability-section" class="hidden">
                <h3>Gérer mes disponibilités</h3>
                <?php if (isset($success)): ?>
                    <div class="alert success">
                        <?php echo $success; ?>
                    </div>
                <?php endif; ?>
                <form id="availability-form" method="POST">
                    <div class="form-group">
                        <label for="available-date">Date:</label>
                        <input type="date" id="available-date" name="date" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Heures disponibles:</label>
                        <div class="time-slots">
                            <?php 
                            // Standard time slots
                            $timeSlots = [
                                '09:00', '09:30', '10:00', '10:30', '11:00', '11:30',
                                '14:00', '14:30', '15:00', '15:30', '16:00', '16:30'
                            ];
                            
                            foreach ($timeSlots as $slot): ?>
                                <div class="time-slot">
                                    <input type="checkbox" id="slot-<?php echo $slot; ?>" name="slots[]" value="<?php echo $slot; ?>" checked>
                                    <label for="slot-<?php echo $slot; ?>"><?php echo $slot; ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn">Enregistrer les disponibilités</button>
                </form>
            </section>
        <?php else: ?>
            <p>Médecin non trouvé.</p>
        <?php endif; ?>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> MediBook. Tous droits réservés.</p>
        </div>
    </footer>

    <script src="js/admin.js"></script>
</body>
</html>