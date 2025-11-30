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

    // Make request to GoDaddy API
    $url = $GODADDY_BASE_URL . "/domains/available?domain=" . urlencode($domain);
    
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

    if ($httpCode !== 200) {
        // If GoDaddy API fails, return demo data
        $extension = substr($domain, strrpos($domain, '.'));
        $demoAvailability = [
            '.com' => rand(0, 100) > 70, // 30% available
            '.net' => rand(0, 100) > 50, // 50% available
            '.org' => rand(0, 100) > 40, // 60% available
            '.info' => rand(0, 100) > 30, // 70% available
            '.co' => rand(0, 100) > 60, // 40% available
            '.me' => rand(0, 100) > 50, // 50% available
        ];
        
        $available = $demoAvailability[$extension] ?? (rand(0, 100) > 50);
        
        echo json_encode([
            'available' => $available,
            'domain' => $domain,
            'source' => 'demo'
        ]);
        exit();
    }

    $data = json_decode($response, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('Invalid JSON response from GoDaddy API');
    }

    echo json_encode([
        'available' => $data['available'] ?? false,
        'domain' => $domain,
        'source' => 'godaddy'
    ]);

} catch (Exception $e) {
    // Return demo data on error
    $domain = $_GET['domain'] ?? 'example.com';
    $extension = substr($domain, strrpos($domain, '.'));
    
    $demoAvailability = [
        '.com' => rand(0, 100) > 70,
        '.net' => rand(0, 100) > 50,
        '.org' => rand(0, 100) > 40,
        '.info' => rand(0, 100) > 30,
        '.co' => rand(0, 100) > 60,
        '.me' => rand(0, 100) > 50,
    ];
    
    $available = $demoAvailability[$extension] ?? (rand(0, 100) > 50);
    
    echo json_encode([
        'available' => $available,
        'domain' => $domain,
        'source' => 'demo',
        'error' => $e->getMessage()
    ]);
}
?>
