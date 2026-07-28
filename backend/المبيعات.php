<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/sales' => array(
        'GET' => function() {
            // Select all sales
            $stmt = $pdo->prepare("SELECT * FROM sales");
            $stmt->execute();
            $sales = $stmt->fetchAll(PDO::FETCH_ASSOC);
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($sales);
        },
        'POST' => function() {
            // Validate input
            if (!isset($input['customer_name']) || !isset($input['product_name']) || !isset($input['quantity']) || !isset($input['price'])) {
                http_response_code(400);
                echo json_encode(array('error' => 'Invalid input'));
                exit;
            }

            // Sanitize input
            $customer_name = filter_var($input['customer_name'], FILTER_SANITIZE_STRING);
            $product_name = filter_var($input['product_name'], FILTER_SANITIZE_STRING);
            $quantity = filter_var($input['quantity'], FILTER_SANITIZE_NUMBER_INT);
            $price = filter_var($input['price'], FILTER_SANITIZE_NUMBER_FLOAT);

            // Insert sale
            $stmt = $pdo->prepare("INSERT INTO sales (customer_name, product_name, quantity, price) VALUES (:customer_name, :product_name, :quantity, :price)");
            $stmt->bindParam(':customer_name', $customer_name);
            $stmt->bindParam(':product_name', $product_name);
            $stmt->bindParam(':quantity', $quantity);
            $stmt->bindParam(':price', $price);
            $stmt->execute();

            http_response_code(201);
            header('Content-Type: application/json');
            echo json_encode(array('message' => 'Sale created successfully'));
        }
    ),
    '/sales/{id}' => array(
        'GET' => function($id) {
            // Select sale by ID
            $stmt = $pdo->prepare("SELECT * FROM sales WHERE id = :id");
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $sale = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$sale) {
                http_response_code(404);
                echo json_encode(array('error' => 'Sale not found'));
                exit;
            }

            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($sale);
        },
        'PUT' => function($id) {
            // Validate input
            if (!isset($input['customer_name']) || !isset($input['product_name']) || !isset($input['quantity']) || !isset($input['price'])) {
                http_response_code(400);
                echo json_encode(array('error' => 'Invalid input'));
                exit;
            }

            // Sanitize input
            $customer_name = filter_var($input['customer_name'], FILTER_SANITIZE_STRING);
            $product_name = filter_var($input['product_name'], FILTER_SANITIZE_STRING);
            $quantity = filter_var($input['quantity'], FILTER_SANITIZE_NUMBER_INT);
            $price = filter_var($input['price'], FILTER_SANITIZE_NUMBER_FLOAT);

            // Check if user is admin
            if ($_SESSION['role'] !== 'admin') {
                http_response_code(403);
                echo json_encode(array('error' => 'Forbidden'));
                exit;
            }

            // Update sale
            $stmt = $pdo->prepare("UPDATE sales SET customer_name = :customer_name, product_name = :product_name, quantity = :quantity, price = :price WHERE id = :id");
            $stmt->bindParam(':customer_name', $customer_name);
            $stmt->bindParam(':product_name', $product_name);
            $stmt->bindParam(':quantity', $quantity);
            $stmt->bindParam(':price', $price);
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(array('message' => 'Sale updated successfully'));
        },
        'DELETE' => function($id) {
            // Check if user is admin
            if ($_SESSION['role'] !== 'admin') {
                http_response_code(403);
                echo json_encode(array('error' => 'Forbidden'));
                exit;
            }

            // Delete sale
            $stmt = $pdo->prepare("DELETE FROM sales WHERE id = :id");
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(array('message' => 'Sale deleted successfully'));
        }
    )
);

// Get route and method from URL
$parts = explode('/', $_SERVER['REQUEST_URI']);
$method = $_SERVER['REQUEST_METHOD'];
$route = implode('/', array_slice($parts, 1));

// Check if route exists
if (isset($routes[$route])) {
    $routeMethods = $routes[$route];
    if (isset($routeMethods[$method])) {
        $routeMethods[$method]($parts[1]);
    } else {
        http_response_code(405);
        echo json_encode(array('error' => 'Method not allowed'));
    }
} else {
    http_response_code(404);
    echo json_encode(array('error' => 'Route not found'));
}