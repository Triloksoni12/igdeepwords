<?php
session_start();
error_log('handle_token.php: Script started');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Handle Token</title>
</head>
<body>
    <script>
        console.log('handle_token.php: JavaScript execution started');

        // Function to parse URL parameters
        function getFragmentParams() {
            var hash = window.location.hash.substr(1);
            var params = {};
            hash.split('&').forEach(function(part) {
                var item = part.split('=');
                params[item[0]] = decodeURIComponent(item[1]);
            });
            return params;
        }

        // Get the parameters from the URL fragment
        var params = getFragmentParams();
        console.log('URL fragment params:', params);
        
        // Check if we have an access token
        if (params.access_token) {
            console.log('Access token found, sending to server');
            // Send the token to the server
            fetch('save_token.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'access_token=' + encodeURIComponent(params.access_token)
            }).then(function(response) {
                console.log('Server response received');
                return response.json();
            }).then(function(data) {
                console.log('Server response data:', data);
                if (data.success) {
                    console.log('Token saved successfully, redirecting to dashboard');
                    window.location.href = 'dashboard.php';
                } else {
                    console.error('Error saving token');
                    alert('Error saving token');
                }
            }).catch(function(error) {
                console.error('Fetch error:', error);
                alert('An error occurred while saving the token: ' + error.message);
            });
        } else {
            console.error('No access token found in URL');
            alert('No access token found in URL');
        }
    </script>
</body>
</html>