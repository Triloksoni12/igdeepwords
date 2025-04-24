<?php
// Include database connection
include '../db.php';

// Fetch skills data
$skillsQuery = '
    SELECT sc.category_name AS skill_category, s.skill_name, s.department_code, s.is_active 
    FROM skills s
    LEFT JOIN skill_category sc ON s.skill_category_name = sc.category_id';

$skillsRes = mysqli_query($con, $skillsQuery);

// Prepare the output for Excel
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="skills_data.xls"');
header('Pragma: no-cache');
header('Expires: 0');

// Output the column headings
echo "Skill Category\tSkill Name\tDepartment Code\tActive\n";

// Output the data
while ($skill = mysqli_fetch_assoc($skillsRes)) {
    echo implode("\t", [
        $skill['skill_category'],
        $skill['skill_name'],
        $skill['department_code'],
        $skill['is_active'] ? 'Yes' : 'No'
    ]) . "\n";
}

// Close the database connection
mysqli_close($con);
exit;
?>