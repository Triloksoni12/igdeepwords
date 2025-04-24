<?php
function has_permission($role_id, $permission_name, $con) {
    // Implement your permission checking logic here
    // This is a basic example; you should adapt it to your specific needs
    $query = "SELECT COUNT(*) FROM permissions 
              WHERE role_id = ? AND permission_name = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("is", $role_id, $permission_name);
    $stmt->execute();
    $result = $stmt->get_result();
    $count = $result->fetch_row()[0];
    return $count > 0;
}