<?php
require_once '../config.php';

header('Content-Type: application/json');

if (!isset($_GET['specialty'])) {
    echo json_encode([]);
    exit;
}

$specialty = $_GET['specialty'];
$conn = getDbConnection();

$stmt = $conn->prepare("SELECT id_medecin, nom FROM medecins WHERE specialite = ?");
$stmt->bind_param("s", $specialty);
$stmt->execute();
$result = $stmt->get_result();
$doctors = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

echo json_encode($doctors);
?>