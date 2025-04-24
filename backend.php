<?php


// print_r($conn);die;
session_start(); // Start session at the beginning
include('db.php');
$employee_code = $_SESSION['employee_code'] ?? null; // Retrieve employee code from session

if (!$employee_code) {
    echo json_encode(['error' => 'Employee not logged in']);
    exit;
}

if (isset($_POST['qualificationFieldsUpdate'])) {
    $qualification = $_POST['qualification'];
    $specialization = $_POST['specialization'];
    $year = $_POST['year'];

    $sql = "INSERT INTO qualifications(`employee_code`,`qualification`,`specialization`,`year_of_graduation`) VALUES ('$employee_code','$qualification','$specialization','$year');";
    // echo $sql;
    // die;
    $result = mysqli_query($con, $sql);
    if ($result) {
        echo 1;
    } else {
        echo 0;
    }
}

if (isset($_POST['loadQualifications'])) {

    // $sql="Update qualifications set qualification='$qualification', specialization='$specialization', year_of_graduation";
    $sql = " SELECT * FROM qualifications WHERE employee_code='$employee_code'";
    // echo $sql;
    // die;
    $result = mysqli_query($con, $sql);
    $resultarray = array();
    while ($row = mysqli_fetch_array($result)) {
        $resultarray[] = $row;

    }

    echo json_encode($resultarray);
}

if (isset($_POST['loadQualificationsOptions'])) {

    // $sql="Update qualifications set qualification='$qualification', specialization='$specialization', year_of_graduation";
    $sql = " SELECT * FROM qualificationtable";
    // echo $sql;
    // die;
    $result = mysqli_query($con, $sql);
    $resultarray = array();
    while ($row = mysqli_fetch_array($result)) {
        $resultarray[] = $row;

    }

    echo json_encode($resultarray);
}

if (isset($_POST['deleteQualification'])) {
    $id = $_POST['id'];
    // $sql="Update qualifications set qualification='$qualification', specialization='$specialization', year_of_graduation";
    $sql = "DELETE FROM qualifications WHERE id='$id'";
    // echo $sql;
    // die;
    $result = mysqli_query($con, $sql);
    if ($result) {
        echo 1;
    } else {
        echo 0;
    }
}



if (isset($_POST['certificationFieldsUpdate'])) {
    $certificationName = $_POST['certificationName'];
    $certificateLevel = $_POST['certificateLevel'];
    $issuedBy = $_POST['issuedBy'];
    $validity = $_POST['validity'];
    $lifetimeValidity=$_POST['lifetimeValidity'];


    $sql = "INSERT INTO certifications(`employee_code`,`certification_name`,`certificate_level`,`issued_by`,`validity`,`lifetime_validity`) VALUES ('$employee_code','$certificationName','$certificateLevel','$issuedBy','$validity','$lifetimeValidity');";
    // echo $sql;
    // die;
    $result = mysqli_query($con, $sql);
    if ($result) {
        echo 1;
    } else {
        echo 0;
    }
}

if (isset($_POST['loadCertifications'])) {
    $sql = " SELECT * FROM certifications WHERE employee_code='$employee_code'";
    // echo $sql;
    // die;
    $result = mysqli_query($con, $sql);
    $resultarray = array();
    while ($row = mysqli_fetch_array($result)) {
        $resultarray[] = $row;

    }

    echo json_encode($resultarray);
}

if (isset($_POST['loadCertificationsOptions'])) {

    // $sql="Update qualifications set qualification='$qualification', specialization='$specialization', year_of_graduation";
    $sql = " SELECT * FROM certificationtable";
    // echo $sql;
    // die;
    $result = mysqli_query($con, $sql);
    $resultarray = array();
    while ($row = mysqli_fetch_array($result)) {
        $resultarray[] = $row;

    }

    echo json_encode($resultarray);
}


if (isset($_POST['deleteCertification'])) {
    $id = $_POST['id'];
    
    $sql = "DELETE FROM certifications WHERE id='$id'";
    // echo $sql;
    // die;
    $result = mysqli_query($con, $sql);
    if ($result) {
        echo 1;
    } else {
        echo 0;
    }
}
?>