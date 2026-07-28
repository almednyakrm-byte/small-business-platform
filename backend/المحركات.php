<?php
require_once 'db.php';

// Read inputs from JSON body
$input = json_decode(file_get_contents('php://input'), true);

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Define allowed roles for each operation
$allowedRoles = array(
    'GET' => array('user', 'admin'),
    'POST' => array('user', 'admin'),
    'PUT' => array('admin'),
    'DELETE' => array('admin')
);

// Check if user has permission for the requested operation
if (!in_array($_SESSION['user_role'], $allowedRoles[$_SERVER['REQUEST_METHOD']])) {
    http_response_code(403);
    echo json_encode(array('error' => 'Forbidden'));
    exit;
}

// Validate input data
if (empty($input)) {
    http_response_code(400);
    echo json_encode(array('error' => 'Invalid request'));
    exit;
}

// Sanitize input data
$input = array_map('trim', $input);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        // Prepare SQL query
        $stmt = $pdo->prepare('SELECT * FROM المحركات');
        $stmt->execute();
        $moharrikat = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Output data
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($moharrikat);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle POST request
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Prepare SQL query
        $stmt = $pdo->prepare('INSERT INTO المحركات (name, description) VALUES (:name, :description)');
        $stmt->bindParam(':name', $input['name']);
        $stmt->bindParam(':description', $input['description']);
        $stmt->execute();
        
        // Output data
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Moharrika created successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle PUT request
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    try {
        // Prepare SQL query
        $stmt = $pdo->prepare('UPDATE المحركات SET name = :name, description = :description WHERE id = :id');
        $stmt->bindParam(':id', $input['id']);
        $stmt->bindParam(':name', $input['name']);
        $stmt->bindParam(':description', $input['description']);
        $stmt->execute();
        
        // Output data
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Moharrika updated successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle DELETE request
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    try {
        // Prepare SQL query
        $stmt = $pdo->prepare('DELETE FROM المحركات WHERE id = :id');
        $stmt->bindParam(':id', $input['id']);
        $stmt->execute();
        
        // Output data
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Moharrika deleted successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}