<?php
// File: BackEnd/api/save_customer.php

// Set headers to allow cross-origin requests (if necessary) and specify JSON content type
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Adjust in production
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['error' => 'Only POST requests are accepted']);
    exit;
}

// Get the raw POST data
$rawData = file_get_contents('php://input');
$data = json_decode($rawData, true);

// Basic validation to ensure required fields are present
if (!isset($data['first_name']) || empty(trim($data['first_name']))) {
    http_response_code(400);
    echo json_encode(['error' => 'First name is required']);
    exit;
}
if (!isset($data['last_name']) || empty(trim($data['last_name']))) {
    http_response_code(400);
    echo json_encode(['error' => 'Last name is required']);
    exit;
}
if (!isset($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'A valid email address is required']);
    exit;
}

// Sanitize inputs before using them (crucial for database insertion)
$firstName = htmlspecialchars(strip_tags(trim($data['first_name'])));
$lastName = htmlspecialchars(strip_tags(trim($data['last_name'])));
$email = filter_var(trim($data['email']), FILTER_SANITIZE_EMAIL);
$interest = isset($data['interest']) ? htmlspecialchars(strip_tags(trim($data['interest']))) : null;
$marketingConsent = isset($data['marketing_consent']) ? (bool)$data['marketing_consent'] : false;
$source = isset($data['source']) ? htmlspecialchars(strip_tags(trim($data['source']))) : 'unknown';

// =====================================================================
// TODO: Database Connection and Insertion
// Replace these dummy credentials with your actual database configuration
// =====================================================================

$dbHost = 'localhost';
$dbName = 'your_database_name';
$dbUser = 'your_database_user';
$dbPass = 'your_database_password';

try {
    // 1. Establish PDO Connection
    $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4", $dbUser, $dbPass);
    // Set PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. Prepare SQL statement (using prepared statements to prevent SQL injection)
    // Assuming you have a table named 'customers'
    $sql = "INSERT INTO customers (first_name, last_name, email, interest, marketing_consent, source) 
            VALUES (:first_name, :last_name, :email, :interest, :marketing_consent, :source)
            ON DUPLICATE KEY UPDATE 
            first_name = :first_name, 
            last_name = :last_name,
            interest = :interest,
            marketing_consent = :marketing_consent"; 
            // The ON DUPLICATE KEY part assumes 'email' is a unique index. 
            // It updates the record if the email already exists.

    $stmt = $pdo->prepare($sql);

    // 3. Bind parameters
    $stmt->bindParam(':first_name', $firstName);
    $stmt->bindParam(':last_name', $lastName);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':interest', $interest);
    
    // PDO needs integers for boolean values (1 for true, 0 for false)
    $consentInt = $marketingConsent ? 1 : 0;
    $stmt->bindParam(':marketing_consent', $consentInt, PDO::PARAM_INT);
    
    $stmt->bindParam(':source', $source);

    // 4. Execute the statement
    $stmt->execute();

    // 5. Return success response
    http_response_code(200); // OK
    echo json_encode([
        'success' => true,
        'message' => 'Customer data saved successfully',
        'customer_id' => $pdo->lastInsertId() // Optional: return the ID of the new/updated row
    ]);

} catch(PDOException $e) {
    // Handle database connection or query errors
    // In a production environment, log the actual error message and return a generic one to the user
    error_log("Database Error in save_customer.php: " . $e->getMessage());
    
    http_response_code(500); // Internal Server Error
    echo json_encode([
        'success' => false,
        'error' => 'A database error occurred while saving the data.'
    ]);
}
?>