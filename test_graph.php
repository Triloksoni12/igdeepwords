<?php
require_once __DIR__ . '/vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

session_start();

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Set up the config
$tenantId = $_ENV['AZURE_TENANT_ID'];
$clientId = $_ENV['AZURE_CLIENT_ID'];
$clientSecret = $_ENV['AZURE_CLIENT_SECRET'];
$redirectUri = 'http://localhost/forcastMainproject4/test_graph.php'; // Adjust this to your actual redirect URI

$guzzle = new Client([
    'verify' => false // Disable SSL verification (not recommended for production)
]);

// Step 1: Redirect to Microsoft login if we don't have an authorization code
if (!isset($_GET['code'])) {
    $authUrl = "https://login.microsoftonline.com/$tenantId/oauth2/v2.0/authorize";
    $authParams = [
        'client_id' => $clientId,
        'response_type' => 'code',
        'redirect_uri' => $redirectUri,
        'response_mode' => 'query',
        'scope' => 'https://graph.microsoft.com/User.Read',
    ];
    
    $fullAuthUrl = $authUrl . '?' . http_build_query($authParams);
    header('Location: ' . $fullAuthUrl);
    exit;
}

// Step 2: Exchange authorization code for access token
if (isset($_GET['code'])) {
    try {
        $tokenUrl = "https://login.microsoftonline.com/$tenantId/oauth2/v2.0/token";
        $tokenResponse = $guzzle->post($tokenUrl, [
            'form_params' => [
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
                'code' => $_GET['code'],
                'redirect_uri' => $redirectUri,
                'grant_type' => 'authorization_code',
            ],
        ]);

        $token = json_decode($tokenResponse->getBody()->getContents(), true);
        $accessToken = $token['access_token'];

        // Step 3: Use the access token to call Microsoft Graph API
        $graphResponse = $guzzle->post('https://graph.microsoft.com/v1.0/me', [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Accept' => 'application/json',
            ],
        ]);

        $user = json_decode($graphResponse->getBody()->getContents(), true);

        if (isset($user['displayName'])) {
            echo "Successfully retrieved user: " . $user['displayName'] . "\n";
            echo "User details: " . print_r($user, true) . "\n";
        } else {
            echo "Failed to retrieve user details.\n";
        }

    } catch (GuzzleException $e) {
        echo 'Error: ' . $e->getMessage() . "\n";
    }
}