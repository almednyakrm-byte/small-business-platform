<?php
require_once 'db.php';

// Get user data from session
$user = $_SESSION['user'];

// Check if user is logged in
if (!$user) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Check if input is valid
if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input']);
    exit;
}

// Define routes
$routes = [
    'GET' => [
        '/projects' => 'getProjects',
        '/projects/:id' => 'getProject'
    ],
    'POST' => [
        '/projects' => 'createProject'
    ],
    'PUT' => [
        '/projects/:id' => 'updateProject'
    ],
    'DELETE' => [
        '/projects/:id' => 'deleteProject'
    ]
];

// Get route
$route = $_SERVER['REQUEST_URI'];
$route = explode('/', $route);
$route = end($route);

// Get method
$method = $_SERVER['REQUEST_METHOD'];

// Get parameters
$params = [];
if (isset($route)) {
    $route = explode('/', $route);
    $params = array_slice($route, 1);
}

// Check if route exists
if (!isset($routes[$method][$route])) {
    http_response_code(404);
    echo json_encode(['error' => 'Route not found']);
    exit;
}

// Call route function
$func = $routes[$method][$route];
$func($params);

// Helper function to get projects
function getProjects() {
    global $db;
    $stmt = $db->prepare('SELECT * FROM projects');
    $stmt->execute();
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($projects);
}

// Helper function to get project
function getProject($params) {
    global $db;
    if (count($params) !== 1) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid parameters']);
        exit;
    }
    $id = $params[0];
    $stmt = $db->prepare('SELECT * FROM projects WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $project = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$project) {
        http_response_code(404);
        echo json_encode(['error' => 'Project not found']);
        exit;
    }
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($project);
}

// Helper function to create project
function createProject() {
    global $db;
    // Validate input
    if (!isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }
    // Sanitize input
    $name = htmlspecialchars($input['name']);
    $description = htmlspecialchars($input['description']);
    // Insert project
    $stmt = $db->prepare('INSERT INTO projects (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Project created successfully']);
}

// Helper function to update project
function updateProject($params) {
    global $db;
    if (count($params) !== 1) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid parameters']);
        exit;
    }
    $id = $params[0];
    // Validate input
    if (!isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }
    // Sanitize input
    $name = htmlspecialchars($input['name']);
    $description = htmlspecialchars($input['description']);
    // Check if user is admin
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    // Update project
    $stmt = $db->prepare('UPDATE projects SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Project updated successfully']);
}

// Helper function to delete project
function deleteProject($params) {
    global $db;
    if (count($params) !== 1) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid parameters']);
        exit;
    }
    $id = $params[0];
    // Check if user is admin
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    // Delete project
    $stmt = $db->prepare('DELETE FROM projects WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Project deleted successfully']);
}