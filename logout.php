<?php
session_start();
session_destroy();

$config = require __DIR__ . '/azure_ad_config.php';

// Construct the logout URL
$logoutUrl = "https://login.microsoftonline.com/common/oauth2/v2.0/logout?post_logout_redirect_uri=" . urlencode($config['post_logout_redirect_uri']);

// Redirect to the Azure AD logout page
header('Location: ' . $logoutUrl);
exit;