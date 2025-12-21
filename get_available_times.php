<?php
require_once '../config.php';

header('Content-Type: application/json');

if (!isset($_GET['doctor']) || !isset($_GET['date'])) {
    echo json_encode([]);
    exit;
}

$doctorId = $_GET['doctor'];
$date = $_GET['date'];
$conn = getDbConnection();

// Get booked times for this doctor on this date
$stmt = $conn->prepare("SELECT heure FROM rendezvous WHERE id_medecin = ? AND date_rdv = ?");
$stmt->bind_param("is", $doctorId, $date);
$stmt->execute();
$result = $stmt->get_result();
$bookedTimes = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Standard working hours (in a real app, this would come from doctor's schedule)
$allTimes = [
    '09:00', '09:30', '10:00', '10:30', '11:00', '11:30',
    '14:00', '14:30', '15:00', '15:30', '16:00', '16:30'
];

// Filter out booked times
$availableTimes = $allTimes;
foreach ($bookedTimes as $booked) {
    $index = array_search($booked['heure'], $availableTimes);
    if ($index !== false) {
        unset($availableTimes[$index]);
    }
}

$conn->close();
echo json_encode(array_values($availableTimes));
?>