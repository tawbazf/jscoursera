<?php
require_once "pdo.php";

// Get the search term
$term = isset($_GET['term']) ? $_GET['term'] : '';

// Search in the Institution table
$stmt = $pdo->prepare("SELECT name FROM Institution WHERE name LIKE :prefix");
$stmt->execute(array(':prefix' => $term . '%'));

$retval = array();
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $retval[] = $row['name'];
}

// Return JSON for jQuery UI autocomplete
header('Content-Type: application/json');
echo json_encode($retval);
?>
