<?php

// Start the session to store user data
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response with their details
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $response = array(
        'status' => 'logged_in',
        'user_id' => $user_id,
        'username' => $username
    );
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Check if the user is trying to register or login
if (isset($_POST['action'])) {
    $action = $_POST['action'];

    // Check if the user is trying to register
    if ($action == 'register') {
        // Check if all required fields are present
        if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
            $username = $_POST['username'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            // Check if the username and email are not empty
            if (!empty($username) && !empty($email)) {
                // Check if the username and email are valid
                if (preg_match('/^[a-zA-Z0-9]+$/', $username) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    // Check if the username is not already taken
                    $query = "SELECT * FROM users WHERE username = ?";
                    $stmt = $mysqli->prepare($query);
                    $stmt->bind_param('s', $username);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    if ($result->num_rows > 0) {
                        // If the username is already taken, return an error message
                        $response = array(
                            'status' => 'error',
                            'message' => 'Username already taken'
                        );
                        header('Content-Type: application/json');
                        echo json_encode($response);
                        exit;
                    }

                    // Hash the password
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                    // Insert the user into the database
                    $query = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
                    $stmt = $mysqli->prepare($query);
                    $stmt->bind_param('sss', $username, $email, $hashed_password);
                    $stmt->execute();

                    // Return a success message
                    $response = array(
                        'status' => 'success',
                        'message' => 'User registered successfully'
                    );
                    header('Content-Type: application/json');
                    echo json_encode($response);
                    exit;
                } else {
                    // If the username or email is invalid, return an error message
                    $response = array(
                        'status' => 'error',
                        'message' => 'Invalid username or email'
                    );
                    header('Content-Type: application/json');
                    echo json_encode($response);
                    exit;
                }
            } else {
                // If the username or email is empty, return an error message
                $response = array(
                    'status' => 'error',
                    'message' => 'Username and email are required'
                );
                header('Content-Type: application/json');
                echo json_encode($response);
                exit;
            }
        } else {
            // If any required field is missing, return an error message
            $response = array(
                'status' => 'error',
                'message' => 'Required fields are missing'
            );
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }
    }

    // Check if the user is trying to login
    elseif ($action == 'login') {
        // Check if all required fields are present
        if (isset($_POST['username']) && isset($_POST['password'])) {
            $username = $_POST['username'];
            $password = $_POST['password'];

            // Check if the username and password are not empty
            if (!empty($username) && !empty($password)) {
                // Check if the username and password are valid
                if (preg_match('/^[a-zA-Z0-9]+$/', $username)) {
                    // Query the database to check if the username and password are correct
                    $query = "SELECT * FROM users WHERE username = ?";
                    $stmt = $mysqli->prepare($query);
                    $stmt->bind_param('s', $username);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    if ($result->num_rows > 0) {
                        $row = $result->fetch_assoc();
                        if (password_verify($password, $row['password'])) {
                            // If the password is correct, store the user's details in the session
                            $_SESSION['user_id'] = $row['id'];
                            $_SESSION['username'] = $username;
                            $response = array(
                                'status' => 'logged_in',
                                'user_id' => $_SESSION['user_id'],
                                'username' => $_SESSION['username']
                            );
                            header('Content-Type: application/json');
                            echo json_encode($response);
                            exit;
                        } else {
                            // If the password is incorrect, return an error message
                            $response = array(
                                'status' => 'error',
                                'message' => 'Incorrect password'
                            );
                            header('Content-Type: application/json');
                            echo json_encode($response);
                            exit;
                        }
                    } else {
                        // If the username is not found, return an error message
                        $response = array(
                            'status' => 'error',
                            'message' => 'Username not found'
                        );
                        header('Content-Type: application/json');
                        echo json_encode($response);
                        exit;
                    }
                } else {
                    // If the username is invalid, return an error message
                    $response = array(
                        'status' => 'error',
                        'message' => 'Invalid username'
                    );
                    header('Content-Type: application/json');
                    echo json_encode($response);
                    exit;
                }
            } else {
                // If the username or password is empty, return an error message
                $response = array(
                    'status' => 'error',
                    'message' => 'Username and password are required'
                );
                header('Content-Type: application/json');
                echo json_encode($response);
                exit;
            }
        } else {
            // If any required field is missing, return an error message
            $response = array(
                'status' => 'error',
                'message' => 'Required fields are missing'
            );
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }
    }

    // If the action is neither 'register' nor 'login', return an error message
    else {
        $response = array(
            'status' => 'error',
            'message' => 'Invalid action'
        );
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}

// If the user is trying to logout, destroy the session
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    session_destroy();
    $response = array(
        'status' => 'logged_out'
    );
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// If the user is not logged in, return a JSON response with their status
$response = array(
    'status' => 'logged_out'
);
header('Content-Type: application/json');
echo json_encode($response);
exit;