<?php
require_once '../config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$appointmentId = $_GET['id'];
$conn = getDbConnection();

// In a real app, you would verify the patient has permission to cancel this appointment
$stmt = $conn->prepare("UPDATE rendezvous SET statut = 'Annulé' WHERE id_rdv = ?");
$stmt->bind_param("i", $appointmentId);
$success = $stmt->execute();
$stmt->close();
$conn->close();

echo json_encode(['success' => $success]);
?>