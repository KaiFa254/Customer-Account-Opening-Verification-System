<?php
// Enable error reporting but don't display to user
error_reporting(E_ALL);
ini_set('display_errors', 0); // Turn off display_errors
ini_set('log_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit(0);
}

// Simple test response first
if (isset($_GET['test'])) {
    echo json_encode(["message" => "API is working", "status" => "success"]);
    exit();
}

// Connect to MySQL
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bankflow_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    echo json_encode(["error" => "Database connection failed: " . $conn->connect_error]);
    exit();
}

// Get the action parameter
$action = isset($_GET['action']) ? $_GET['action'] : '';

try {
    if ($action == 'save_account') {
        // Get JSON input
        $json_input = file_get_contents("php://input");
        $data = json_decode($json_input, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception("Invalid JSON data");
        }
        
        // Validate required fields
        if (empty($data['firstName']) || empty($data['lastName']) || empty($data['email']) || empty($data['accountType'])) {
            throw new Exception("Missing required fields: firstName, lastName, email, accountType");
        }
        
        // Generate account number
        $account_number = 'ACC' . time() . rand(100, 999);
        
        // Prepare SQL statement with correct parameter count
        $sql = "INSERT INTO accounts (first_name, last_name, email, phone, dob, id_type, id_number, address, account_type, balance, status, account_number) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        
        // Bind parameters - make sure all 12 parameters are provided
        $status = 'pending';
        $phone = $data['phone'] ?? '';
        $dob = $data['dob'] ?? '';
        $id_type = $data['idType'] ?? '';
        $id_number = $data['idNumber'] ?? '';
        $address = $data['address'] ?? '';
        $balance = $data['initialDeposit'] ?? 0;
        
        $stmt->bind_param("sssssssssdss", 
            $data['firstName'],
            $data['lastName'], 
            $data['email'],
            $phone,
            $dob,
            $id_type,
            $id_number,
            $address,
            $data['accountType'],
            $balance,
            $status,
            $account_number
        );
        
        if ($stmt->execute()) {
            echo json_encode([
                "success" => true,
                "message" => "Account saved successfully!", 
                "accountNumber" => $account_number,
                "id" => $stmt->insert_id
            ]);
        } else {
            throw new Exception("Execute failed: " . $stmt->error);
        }
        
        $stmt->close();
        
    } elseif ($action == 'get_accounts') {
        $result = $conn->query("SELECT * FROM accounts ORDER BY id DESC");
        
        if (!$result) {
            throw new Exception("Query failed: " . $conn->error);
        }
        
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $row['balance'] = floatval($row['balance']);
            $rows[] = $row;
        }
        
        echo json_encode($rows);
        
    } elseif ($action == 'update_account_status') {
        // Get JSON input
        $json_input = file_get_contents("php://input");
        $data = json_decode($json_input, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception("Invalid JSON data");
        }
        
        // Validate required fields
        if (empty($data['accountId']) || empty($data['status'])) {
            throw new Exception("Missing required fields: accountId, status");
        }
        
        // Validate status value
        $validStatuses = ['pending', 'verified', 'approved', 'rejected'];
        if (!in_array($data['status'], $validStatuses)) {
            throw new Exception("Invalid status value. Must be one of: " . implode(', ', $validStatuses));
        }
        
        // Prepare SQL statement to update account status
        $sql = "UPDATE accounts SET status = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        
        $stmt->bind_param("si", $data['status'], $data['accountId']);
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo json_encode([
                    "success" => true,
                    "message" => "Account status updated successfully!"
                ]);
            } else {
                throw new Exception("No account found with the specified ID");
            }
        } else {
            throw new Exception("Execute failed: " . $stmt->error);
        }
        
        $stmt->close();
        
    } else {
        echo json_encode(["error" => "Unknown action: " . $action]);
    }
    
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}

$conn->close();
?>