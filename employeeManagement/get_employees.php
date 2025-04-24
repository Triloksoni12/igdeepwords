<?php
include '../db.php'; // Include your database connection
session_start();
// Initialize search variables
$searchTitle = isset($_POST['title']) ? $_POST['title'] : '';
$searchLocation = isset($_POST['location']) ? $_POST['location'] : '';
$searchDepartment = isset($_POST['department']) ? $_POST['department'] : '';

// Construct SQL query based on search filters
$sql = "SELECT employee_id, first_name, last_name, email, role, title, reporting_manager, is_active FROM employee WHERE 1=1";
if (!empty($searchTitle)) {
    $sql .= " AND (first_name LIKE '%$searchTitle%' OR last_name LIKE '%$searchTitle%' OR employee_code LIKE '%$searchTitle%')";
}
if (!empty($searchLocation)) {
    $sql .= " AND location = '$searchLocation'";
}
if (!empty($searchDepartment)) {
    $sql .= " AND department = '$searchDepartment'";
}

// Fetch employees from the database
$result = $conn->query($sql);
if (!$result) {
    echo "Error fetching employees: " . $conn->error;
    exit();
}
  
// Prepare employees array
$employees = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $employees[] = [
            'employee_code' => 'EMP' . str_pad($row['employee_id'], 3, '0', STR_PAD_LEFT), // Generate employee code
            'first_name' => $row['first_name'],
            'last_name' => $row['last_name'],
            'email' => $row['email'],
            'role' => $row['role'],
            'title' => $row['title'],
            'manager' => $row['reporting_manager'],
            'is_active' => $row['is_active'],  // Fetching active status from the database
            'id' => $row['employee_id']
        ];
    }
}
$_SESSION['empcode'] = $employees['employee_code'];
echo
"  <script>
      console.log($_SESSION[empcode])
</script>";
// Output employee rows
foreach ($employees as $employee) {
    echo "
    <tr>
        <td>" . htmlspecialchars($employee['employee_code']) . "</td>
        <td>" . htmlspecialchars($employee['first_name']) . "</td>
        <td>" . htmlspecialchars($employee['last_name']) . "</td>
        <td>" . htmlspecialchars($employee['email']) . "</td>
        <td>" . htmlspecialchars($employee['role']) . "</td>
        <td>" . htmlspecialchars($employee['title']) . "</td>
        <td>" . htmlspecialchars($employee['manager']) . "</td>
        <td>
            <input type='checkbox' value='" . $employee['id'] . "' name='is_active[]' " . ($employee['is_active'] ? 'checked' : '') . " class='checkbox' data-id='" . $employee['id'] . "' />
        </td>
        <td class='actions'>
            <a href='addEmployees.php?id=" . $employee['id'] . "' class='text-primary' title='Edit'>
                <i class='fas fa-edit'></i>
            </a>
            <a href='viewEmployees.php?id=" . $employee['id'] . "' class='text-info' title='View'>
                <i class='fas fa-eye'></i>
            </a>
        </td>
    </tr>";
}

// Close the database connection
$conn->close();
?>
