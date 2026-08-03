<?php
require_once 'db.php';

// Initialize PDO connection
$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME;
$pdo = new PDO($dsn, DB_USER, DB_PASSWORD);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Function to validate user role
function validateUserRole($role) {
    // Assuming a session-based authentication system
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== $role) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
}

// Function to validate and sanitize input data
function validateAndSanitizeInput($data) {
    $validatedData = [];
    foreach ($data as $key => $value) {
        $validatedData[$key] = trim(htmlspecialchars($value));
    }
    return $validatedData;
}

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate user role (logged-in users only)
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Retrieve flights data
    $stmt = $pdo->prepare('SELECT * FROM flights');
    $stmt->execute();
    $flights = $stmt->fetchAll(PDO::FETCH_ASSOC);

    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($flights);
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate user role (logged-in users only)
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Read input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input data
    $validatedData = validateAndSanitizeInput($data);

    // Insert new flight data
    $stmt = $pdo->prepare('INSERT INTO flights (flight_number, departure, arrival, departure_time, arrival_time) VALUES (:flight_number, :departure, :arrival, :departure_time, :arrival_time)');
    $stmt->bindParam(':flight_number', $validatedData['flight_number']);
    $stmt->bindParam(':departure', $validatedData['departure']);
    $stmt->bindParam(':arrival', $validatedData['arrival']);
    $stmt->bindParam(':departure_time', $validatedData['departure_time']);
    $stmt->bindParam(':arrival_time', $validatedData['arrival_time']);
    $stmt->execute();

    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Flight created successfully']);
}

// Handle PUT requests
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Validate user role (admin-only)
    validateUserRole('admin');

    // Read input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input data
    $validatedData = validateAndSanitizeInput($data);

    // Update existing flight data
    $stmt = $pdo->prepare('UPDATE flights SET flight_number = :flight_number, departure = :departure, arrival = :arrival, departure_time = :departure_time, arrival_time = :arrival_time WHERE id = :id');
    $stmt->bindParam(':id', $validatedData['id']);
    $stmt->bindParam(':flight_number', $validatedData['flight_number']);
    $stmt->bindParam(':departure', $validatedData['departure']);
    $stmt->bindParam(':arrival', $validatedData['arrival']);
    $stmt->bindParam(':departure_time', $validatedData['departure_time']);
    $stmt->bindParam(':arrival_time', $validatedData['arrival_time']);
    $stmt->execute();

    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Flight updated successfully']);
}

// Handle DELETE requests
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Validate user role (admin-only)
    validateUserRole('admin');

    // Read input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize input data
    $validatedData = validateAndSanitizeInput($data);

    // Delete existing flight data
    $stmt = $pdo->prepare('DELETE FROM flights WHERE id = :id');
    $stmt->bindParam(':id', $validatedData['id']);
    $stmt->execute();

    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Flight deleted successfully']);
}