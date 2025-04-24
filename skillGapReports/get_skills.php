<?php
header('Content-Type: application/json');
include '../db.php';
$sql = "SELECT DISTINCT skill_name FROM skills";
$result = $con->query($sql);

if ($result->num_rows > 0) {
    $skills = [];
    while($row = $result->fetch_assoc()) {
        $skills[] = $row;
    }
    echo json_encode($skills);
} else {
    echo json_encode([]);
}

$conn->close();
?>
