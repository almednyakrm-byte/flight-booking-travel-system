<?php
// Start the session to track user login status
session_start();

// Import the database connection script
require_once 'db.php';

// Check if the request method is GET (to check session status)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Check if the user is logged in
    if (isset($_SESSION['user_id'])) {
        // If logged in, return the user's session data
        $responseData = [
            'status' => 'logged_in',
            'user_id' => $_SESSION['user_id'],
            'username' => $_SESSION['username']
        ];
        header('Content-Type: application/json');
        echo json_encode($responseData);
    } else {
        // If not logged in, return a not logged in status
        $responseData = [
            'status' => 'not_logged_in'
        ];
        header('Content-Type: application/json');
        echo json_encode($responseData);
    }
}

// Check if the request method is POST (to handle login and registration)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if the action is set
    if (isset($_POST['action'])) {
        // Check if the action is login
        if ($_POST['action'] === 'login') {
            // Check if the username and password fields are set
            if (isset($_POST['username']) && isset($_POST['password'])) {
                // Prepare the username and password for security checks
                $username = trim($_POST['username']);
                $password = trim($_POST['password']);

                // Check if the username and password are not empty
                if (!empty($username) && !empty($password)) {
                    // Prepare a SQL query to select the user data
                    $query = "SELECT user_id, username, password FROM users WHERE username = ?";

                    // Prepare the statement
                    $stmt = $mysqli->prepare($query);

                    // Bind the username parameter
                    $stmt->bind_param("s", $username);

                    // Execute the query
                    $stmt->execute();

                    // Get the result
                    $result = $stmt->get_result();

                    // Check if the user exists
                    if ($result->num_rows === 1) {
                        // Get the user data
                        $userData = $result->fetch_assoc();

                        // Check if the password is correct
                        if (password_verify($password, $userData['password'])) {
                            // If the password is correct, start a new session
                            $_SESSION['user_id'] = $userData['user_id'];
                            $_SESSION['username'] = $userData['username'];

                            // Return a logged in status
                            $responseData = [
                                'status' => 'logged_in',
                                'user_id' => $_SESSION['user_id'],
                                'username' => $_SESSION['username']
                            ];
                            header('Content-Type: application/json');
                            echo json_encode($responseData);
                        } else {
                            // If the password is incorrect, return an error
                            $responseData = [
                                'status' => 'error',
                                'message' => 'Invalid username or password'
                            ];
                            header('Content-Type: application/json');
                            echo json_encode($responseData);
                        }
                    } else {
                        // If the user does not exist, return an error
                        $responseData = [
                            'status' => 'error',
                            'message' => 'Invalid username or password'
                        ];
                        header('Content-Type: application/json');
                        echo json_encode($responseData);
                    }
                } else {
                    // If the username or password is empty, return an error
                    $responseData = [
                        'status' => 'error',
                        'message' => 'Please fill in all fields'
                    ];
                    header('Content-Type: application/json');
                    echo json_encode($responseData);
                }
            } else {
                // If the username or password field is not set, return an error
                $responseData = [
                    'status' => 'error',
                    'message' => 'Please fill in all fields'
                ];
                header('Content-Type: application/json');
                echo json_encode($responseData);
            }
        }

        // Check if the action is register
        if ($_POST['action'] === 'register') {
            // Check if the username, email, and password fields are set
            if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
                // Prepare the username, email, and password for security checks
                $username = trim($_POST['username']);
                $email = trim($_POST['email']);
                $password = trim($_POST['password']);

                // Check if the username, email, and password are not empty
                if (!empty($username) && !empty($email) && !empty($password)) {
                    // Prepare a SQL query to check if the username or email already exists
                    $query = "SELECT user_id FROM users WHERE username = ? OR email = ?";

                    // Prepare the statement
                    $stmt = $mysqli->prepare($query);

                    // Bind the username and email parameters
                    $stmt->bind_param("ss", $username, $email);

                    // Execute the query
                    $stmt->execute();

                    // Get the result
                    $result = $stmt->get_result();

                    // Check if the username or email already exists
                    if ($result->num_rows === 0) {
                        // Hash the password for security
                        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                        // Prepare a SQL query to insert the new user data
                        $query = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";

                        // Prepare the statement
                        $stmt = $mysqli->prepare($query);

                        // Bind the username, email, and password parameters
                        $stmt->bind_param("sss", $username, $email, $hashedPassword);

                        // Execute the query
                        if ($stmt->execute()) {
                            // If the query is successful, return a success message
                            $responseData = [
                                'status' => 'success',
                                'message' => 'User registered successfully'
                            ];
                            header('Content-Type: application/json');
                            echo json_encode($responseData);
                        } else {
                            // If the query fails, return an error
                            $responseData = [
                                'status' => 'error',
                                'message' => 'Failed to register user'
                            ];
                            header('Content-Type: application/json');
                            echo json_encode($responseData);
                        }
                    } else {
                        // If the username or email already exists, return an error
                        $responseData = [
                            'status' => 'error',
                            'message' => 'Username or email already exists'
                        ];
                        header('Content-Type: application/json');
                        echo json_encode($responseData);
                    }
                } else {
                    // If the username, email, or password is empty, return an error
                    $responseData = [
                        'status' => 'error',
                        'message' => 'Please fill in all fields'
                    ];
                    header('Content-Type: application/json');
                    echo json_encode($responseData);
                }
            } else {
                // If the username, email, or password field is not set, return an error
                $responseData = [
                    'status' => 'error',
                    'message' => 'Please fill in all fields'
                ];
                header('Content-Type: application/json');
                echo json_encode($responseData);
            }
        }

        // Check if the action is logout
        if ($_POST['action'] === 'logout') {
            // Unset the session variables
            unset($_SESSION['user_id']);
            unset($_SESSION['username']);

            // Destroy the session
            session_destroy();

            // Return a logged out status
            $responseData = [
                'status' => 'logged_out'
            ];
            header('Content-Type: application/json');
            echo json_encode($responseData);
        }
    }
}