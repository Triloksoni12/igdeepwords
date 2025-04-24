<?php
session_start();
error_log('Received request to save_token.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['access_token'])) {
    $_SESSION['access_token'] = $_POST['access_token'];
    error_log('Access token saved to session');
    echo json_encode(['success' => true]);
} else {
    error_log('Failed to save access token. POST data: ' . print_r($_POST, true));
    echo json_encode(['success' => false]);
}