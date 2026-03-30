<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Services\MpesaService;
use Illuminate\Support\Facades\Log;

$service = new MpesaService();
echo "Attempting to get M-Pesa Access Token...\n";
$token = $service->getAccessToken();

if ($token) {
    echo "Success! Token: " . substr($token, 0, 10) . "...\n";
} else {
    echo "Failed to get token. Check storage/logs/laravel.log for details.\n";
    // Manually trigger a check to see if we can get the error body here
    $consumerKey = config('mpesa.consumer_key');
    $consumerSecret = config('mpesa.consumer_secret');
    $env = config('mpesa.env', 'sandbox');
    $url = config("mpesa.base_url.{$env}") . config('mpesa.endpoints.oauth');

    echo "Testing Connection directly to: $url\n";
    echo "Key: " . substr($consumerKey, 0, 5) . "...\n";
    
    $credentials = base64_encode($consumerKey . ':' . $consumerSecret);
    $response = Illuminate\Support\Facades\Http::withHeaders([
        'Authorization' => 'Basic ' . $credentials
    ])->get($url);

    echo "Status: " . $response->status() . "\n";
    echo "Body: " . $response->body() . "\n";
}
