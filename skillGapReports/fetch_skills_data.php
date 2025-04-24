<?php
include '../db.php';

if (isset($_SESSION['empcode'])) {

    $query = "SELECT skill_name, proficiency_level FROM rate_proficiency WHERE employee_code = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param('i', $_SESSION['empcode']);
    $stmt->execute();
    $result = $stmt->get_result();
    $skills = [];
    $proficiencyLevels = [];
    while ($row = $result->fetch_assoc()) {
        $skills[] = $row['skill_name'];
        $proficiencyLevels[] = $row['proficiency_level'];
    }

    echo json_encode([
        'skills' => $skills,
        'proficiencyLevels' => $proficiencyLevels
    ]);
}
?>
