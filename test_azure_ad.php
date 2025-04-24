<?php
session_start();
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/AzureADHelper.php';

try {
    $azureAD = new AzureADHelper();

    if (!isset($_GET['code'])) {
        // If we don't have an authorization code, get one
        $authUrl = $azureAD->getAuthorizationUrl();
        $_SESSION['oauth2state'] = $azureAD->getState();
        header('Location: ' . $authUrl);
        exit;
    } elseif (empty($_GET['state']) || ($_GET['state'] !== $_SESSION['oauth2state'])) {
        // State is invalid, possible CSRF attack in progress
        unset($_SESSION['oauth2state']);
        exit('Invalid state');
    } else {
        // Try to get an access token using the authorization code grant.
        $token = $azureAD->getAccessToken($_GET['code']);

        // Initialize the Graph client with the access token
        $azureAD->initializeGraphForUserAuth($token->getToken());

        // Using the access token, we can get user groups
        $groups = $azureAD->getUserGroups();

        echo '<h2>Your AD Groups:</h2>';
        echo '<ul>';
        foreach ($groups as $group) {
            if ($group instanceof Group) {
                echo '<li>' . htmlspecialchars($group->getDisplayName()) . '</li>';
            }
        }
        echo '</ul>';
    }
} catch (\Exception $e) {
    // Handle any errors
    echo '<h2>Error:</h2>';
    echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
}