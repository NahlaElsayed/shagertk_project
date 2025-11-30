<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// GoDaddy API Configuration
$GODADDY_API_KEY = "h2Un75cJGMzs_Sjgmb6NhWhQxswu7AUJoEy";
$GODADDY_API_SECRET = "Wo5ZECuLaoTapJgtaVV4WR";
$GODADDY_BASE_URL = "https://api.ote-godaddy.com/v1";

try {
    // Get domain from query parameter
    $domain = $_GET['domain'] ?? '';
    
    if (empty($domain)) {
        throw new Exception('Domain parameter is required');
    }

    // Validate domain format
    if (!filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
        throw new Exception('Invalid domain format');
    }

    // Make request to GoDaddy API for pricing
    $url = $GODADDY_BASE_URL . "/domains/purchase/schema/" . urlencode($domain);
    
    $headers = [
        "Authorization: sso-key {$GODADDY_API_KEY}:{$GODADDY_API_SECRET}",
        "Accept: application/json",
        "Content-Type: application/json"
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        throw new Exception("cURL Error: " . $error);
    }

    if ($httpCode === 200) {
        $data = json_decode($response, true);
        
        if (json_last_error() === JSON_ERROR_NONE && isset($data['price'])) {
            // Convert USD to SAR (approximate rate: 1 USD = 3.75 SAR)
            $priceInSAR = round(($data['price'] ?? 12) * 3.75);
            
            echo json_encode([
                'price' => $priceInSAR,
                'currency' => 'SAR',
                'domain' => $domain,
                'source' => 'godaddy'
            ]);
            exit();
        }
    }

    // Fallback pricing if GoDaddy API fails
    throw new Exception('GoDaddy API failed, using fallback pricing');

} catch (Exception $e) {
    // Return fallback pricing
    $domain = $_GET['domain'] ?? 'example.com';
    $extension = substr($domain, strrpos($domain, '.'));
    
    $fallbackPricing = [
        '.com' => 45,
        '.net' => 55,
        '.org' => 50,
        '.info' => 40,
        '.co' => 60,
        '.me' => 70,
    ];
    
    $price = $fallbackPricing[$extension] ?? 50;
    
    echo json_encode([
        'price' => $price,
        'currency' => 'SAR',
        'domain' => $domain,
        'source' => 'fallback',
        'error' => $e->getMessage()
    ]);
}
?>
