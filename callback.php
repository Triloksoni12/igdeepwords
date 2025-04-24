<?php
session_start();
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/helpers/AzureADHelper.php';

$azureAD = new AzureADHelper();

if (isset($_GET['code'])) {
    $token = $azureAD->getAccessToken($_GET['code']);
    $groups = $azureAD->getUserGroups($token->getToken());
    
    $_SESSION['user_groups'] = array_map(function($group) {
        return $group->getDisplayName();
    }, $groups);
    
    header('Location: /forcastMainproject4/dashboard.php');
    exit;
} else {
    die('Authorization code not received');
}