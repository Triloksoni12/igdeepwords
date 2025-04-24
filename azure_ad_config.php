<?php

$tenant_id = '79e9a183-1467-492e-b825-3ef559b468bd';

return [
    'client_id' => 'fda7cf24-d81f-43e8-9634-eddc71b2de33',
    'client_secret' => 'CGf8Q~mm1Q7eJV0HinbQKSsIUqervM8WAThzrbaw',
    'redirect_uri' => 'https://forecasthr-hzapd9e2hjaaatbc.eastus2-01.azurewebsites.net/login.php',
    'authority' => 'https://login.microsoftonline.com/',
    'tenant_id' => $tenant_id,
    'graph_api_url' => 'https://graph.microsoft.com',
    'scopes' => ['https://graph.microsoft.com/.default'],
    'post_logout_redirect_uri' => 'https://forecasthr-hzapd9e2hjaaatbc.eastus2-01.azurewebsites.net/',
    
    // Additional settings that might be useful
    'metadata_url' => "https://login.microsoftonline.com/{$tenant_id}/v2.0/.well-known/openid-configuration",
    'token_endpoint' => "https://login.microsoftonline.com/{$tenant_id}/oauth2/v2.0/token",
    'authorize_endpoint' => "https://login.microsoftonline.com/{$tenant_id}/oauth2/v2.0/authorize",
    'logout_endpoint' => "https://login.microsoftonline.com/{$tenant_id}/oauth2/v2.0/logout",
    
    // Application-specific settings
    'app_name' => 'ForcastMainProject4',
    'app_version' => '1.0.0',
    
    // Logging settings
    'log_level' => 'info', // Options: debug, info, warning, error
    'log_file' => __DIR__ . '/logs/azure_ad.log',
];
