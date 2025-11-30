<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Database configuration
$host = 'localhost';
$dbname = 'shagertk_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Fallback to JSON file storage
    $useDatabase = false;
}

$method = $_SERVER['REQUEST_METHOD'];
$request_uri = $_SERVER['REQUEST_URI'];

// Extract endpoint from URI
$path = parse_url($request_uri, PHP_URL_PATH);
$path_parts = explode('/', trim($path, '/'));

switch ($method) {
    case 'POST':
        handleCreateOrder();
        break;
    case 'GET':
        handleGetOrders();
        break;
    case 'PUT':
        handleUpdateOrder();
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

function handleCreateOrder() {
    global $pdo, $useDatabase;
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid JSON input']);
        return;
    }
    
    // Validate required fields
    $required_fields = ['payment_id', 'status', 'amount'];
    foreach ($required_fields as $field) {
        if (!isset($input[$field])) {
            http_response_code(400);
            echo json_encode(['error' => "Missing required field: $field"]);
            return;
        }
    }
    
    $order_data = [
        'id' => generateOrderId(),
        'payment_id' => $input['payment_id'],
        'status' => $input['status'],
        'amount' => floatval($input['amount']),
        'domains' => $input['domains'] ?? [],
        'hosting' => $input['hosting'] ?? null,
        'duration' => intval($input['duration'] ?? 1),
        'customer_info' => $input['customer_info'] ?? [],
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ];
    
    try {
        if (isset($useDatabase) && $useDatabase === false) {
            // Save to JSON file
            $result = saveToJsonFile($order_data);
        } else {
            // Save to database
            $result = saveToDatabase($pdo, $order_data);
        }
        
        if ($result) {
            // Send confirmation email (if email service is configured)
            sendConfirmationEmail($order_data);
            
            // Log the order
            logOrder($order_data);
            
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Order created successfully',
                'order_id' => $order_data['id'],
                'data' => $order_data
            ]);
        } else {
            throw new Exception('Failed to save order');
        }
        
    } catch (Exception $e) {
        error_log("Order creation error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode([
            'error' => 'Failed to create order',
            'message' => $e->getMessage()
        ]);
    }
}

function handleGetOrders() {
    global $pdo, $useDatabase;
    
    try {
        if (isset($useDatabase) && $useDatabase === false) {
            $orders = getFromJsonFile();
        } else {
            $orders = getFromDatabase($pdo);
        }
        
        echo json_encode([
            'success' => true,
            'data' => $orders
        ]);
        
    } catch (Exception $e) {
        error_log("Get orders error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode([
            'error' => 'Failed to retrieve orders',
            'message' => $e->getMessage()
        ]);
    }
}

function handleUpdateOrder() {
    global $pdo, $useDatabase;
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input or missing order ID']);
        return;
    }
    
    try {
        if (isset($useDatabase) && $useDatabase === false) {
            $result = updateJsonFile($input);
        } else {
            $result = updateDatabase($pdo, $input);
        }
        
        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Order updated successfully'
            ]);
        } else {
            throw new Exception('Order not found or update failed');
        }
        
    } catch (Exception $e) {
        error_log("Order update error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode([
            'error' => 'Failed to update order',
            'message' => $e->getMessage()
        ]);
    }
}

function saveToDatabase($pdo, $order_data) {
    $sql = "INSERT INTO domain_orders (
        id, payment_id, status, amount, domains, hosting, duration, 
        customer_info, created_at, updated_at
    ) VALUES (
        :id, :payment_id, :status, :amount, :domains, :hosting, :duration,
        :customer_info, :created_at, :updated_at
    )";
    
    $stmt = $pdo->prepare($sql);
    
    return $stmt->execute([
        ':id' => $order_data['id'],
        ':payment_id' => $order_data['payment_id'],
        ':status' => $order_data['status'],
        ':amount' => $order_data['amount'],
        ':domains' => json_encode($order_data['domains']),
        ':hosting' => json_encode($order_data['hosting']),
        ':duration' => $order_data['duration'],
        ':customer_info' => json_encode($order_data['customer_info']),
        ':created_at' => $order_data['created_at'],
        ':updated_at' => $order_data['updated_at']
    ]);
}

function getFromDatabase($pdo) {
    $sql = "SELECT * FROM domain_orders ORDER BY created_at DESC LIMIT 100";
    $stmt = $pdo->query($sql);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Decode JSON fields
    foreach ($orders as &$order) {
        $order['domains'] = json_decode($order['domains'], true);
        $order['hosting'] = json_decode($order['hosting'], true);
        $order['customer_info'] = json_decode($order['customer_info'], true);
    }
    
    return $orders;
}

function updateDatabase($pdo, $data) {
    $sql = "UPDATE domain_orders SET 
        status = :status, 
        updated_at = :updated_at 
        WHERE id = :id";
    
    $stmt = $pdo->prepare($sql);
    
    return $stmt->execute([
        ':id' => $data['id'],
        ':status' => $data['status'],
        ':updated_at' => date('Y-m-d H:i:s')
    ]);
}

function saveToJsonFile($order_data) {
    $file_path = __DIR__ . '/data/domain_orders.json';
    
    // Create directory if it doesn't exist
    $dir = dirname($file_path);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    
    // Load existing orders
    $orders = [];
    if (file_exists($file_path)) {
        $existing_data = file_get_contents($file_path);
        $orders = json_decode($existing_data, true) ?: [];
    }
    
    // Add new order
    $orders[] = $order_data;
    
    // Keep only last 1000 orders
    if (count($orders) > 1000) {
        $orders = array_slice($orders, -1000);
    }
    
    // Save to file
    return file_put_contents($file_path, json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function getFromJsonFile() {
    $file_path = __DIR__ . '/data/domain_orders.json';
    
    if (!file_exists($file_path)) {
        return [];
    }
    
    $data = file_get_contents($file_path);
    return json_decode($data, true) ?: [];
}

function updateJsonFile($update_data) {
    $file_path = __DIR__ . '/data/domain_orders.json';
    
    if (!file_exists($file_path)) {
        return false;
    }
    
    $orders = json_decode(file_get_contents($file_path), true) ?: [];
    
    foreach ($orders as &$order) {
        if ($order['id'] === $update_data['id']) {
            $order['status'] = $update_data['status'];
            $order['updated_at'] = date('Y-m-d H:i:s');
            
            file_put_contents($file_path, json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            return true;
        }
    }
    
    return false;
}

function generateOrderId() {
    return 'DOM_' . date('Ymd') . '_' . strtoupper(substr(uniqid(), -8));
}

function sendConfirmationEmail($order_data) {
    // Email configuration (configure according to your email service)
    $to = $order_data['customer_info']['email'] ?? '';
    
    if (empty($to)) {
        return false;
    }
    
    $subject = 'تأكيد طلب حجز الدومين والاستضافة - شجرتك';
    
    $message = "
    <html dir='rtl'>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; direction: rtl; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, rgba(211, 171, 85, 1), rgba(211, 171, 85, 0.8)); color: white; padding: 20px; text-align: center; }
            .content { padding: 20px; background: #f8f9fa; }
            .order-details { background: white; padding: 15px; margin: 10px 0; border-radius: 8px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>تم تأكيد طلبك بنجاح!</h2>
            </div>
            <div class='content'>
                <p>عزيزي العميل،</p>
                <p>شكراً لك لاختيار شجرتك. تم تأكيد طلبك وسيتم تفعيل خدماتك خلال 24 ساعة.</p>
                
                <div class='order-details'>
                    <h3>تفاصيل الطلب:</h3>
                    <p><strong>رقم الطلب:</strong> {$order_data['id']}</p>
                    <p><strong>رقم المعاملة:</strong> {$order_data['payment_id']}</p>
                    <p><strong>المبلغ المدفوع:</strong> {$order_data['amount']} ريال</p>
                    <p><strong>تاريخ الطلب:</strong> {$order_data['created_at']}</p>
                </div>
                
                <p>سيتم التواصل معك قريباً لإكمال إعداد خدماتك.</p>
                <p>مع تحيات فريق شجرتك</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    $headers = [
        'MIME-Version: 1.0',
        'Content-type: text/html; charset=UTF-8',
        'From: noreply@shagertk.com',
        'Reply-To: support@shagertk.com'
    ];
    
    return mail($to, $subject, $message, implode("\r\n", $headers));
}

function logOrder($order_data) {
    $log_file = __DIR__ . '/logs/domain_orders.log';
    
    // Create directory if it doesn't exist
    $dir = dirname($log_file);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    
    $log_entry = date('Y-m-d H:i:s') . " - New order created: " . $order_data['id'] . 
                 " - Payment ID: " . $order_data['payment_id'] . 
                 " - Amount: " . $order_data['amount'] . " SAR\n";
    
    file_put_contents($log_file, $log_entry, FILE_APPEND | LOCK_EX);
}

// Create database table if it doesn't exist
function createDatabaseTable($pdo) {
    $sql = "CREATE TABLE IF NOT EXISTS domain_orders (
        id VARCHAR(50) PRIMARY KEY,
        payment_id VARCHAR(100) NOT NULL,
        status VARCHAR(20) NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        domains JSON,
        hosting JSON,
        duration INT DEFAULT 1,
        customer_info JSON,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_payment_id (payment_id),
        INDEX idx_status (status),
        INDEX idx_created_at (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    try {
        $pdo->exec($sql);
        return true;
    } catch (PDOException $e) {
        error_log("Database table creation error: " . $e->getMessage());
        return false;
    }
}

// Initialize database table if using database
if (isset($pdo)) {
    createDatabaseTable($pdo);
    $useDatabase = true;
}
?>
