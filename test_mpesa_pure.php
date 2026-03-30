<?php
$consumerKey = 'MGxGChAz2a0ulglJdpo1nRpLDwgjgIckqIJsRRthQkbGvwc';
$consumerSecret = '243DaA9yGcCR7cP6m1v4Afd8EejR5jaNONVKUP9PZwA0sMc7vzVEMJFbLvzGEGMx';
$url = 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';

echo "Testing credentials...\n";
$credentials = base64_encode($consumerKey . ':' . $consumerSecret);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Basic ' . $credentials]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // For local testing if needed

$response = curl_exec($ch);
$info = curl_getinfo($ch);

echo "HTTP Status: " . $info['http_code'] . "\n";
echo "Response Body:\n" . $response . "\n";
curl_close($ch);
