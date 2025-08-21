<?php
session_start();
header('Content-Type: application/json');

try {
    require_once '../config/database.php';
    $database = new Database();
    $db = $database->connect();
    
    if (!$db) {
        throw new Exception("Database connection failed");
    }
    
    if (empty($_POST)) {
        echo json_encode(['success' => false, 'message' => 'No POST data received']);
        exit;
    }
    
    $action = $_POST['action'] ?? '';
    if (empty($action)) {
        echo json_encode(['success' => false, 'message' => 'Action parameter missing']);
        exit;
    }
    
    switch($action) {
        case 'login':
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            if (empty($email) || empty($password)) {
                echo json_encode(['success' => false, 'message' => 'Email and password required']);
                exit;
            }
            
            $stmt = $db->prepare("SELECT id, password FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];

                $profileStmt = $db->prepare("SELECT id FROM user_profiles WHERE user_id = ?");
                $profileStmt->execute([$user['id']]);
                if ($profileStmt->fetch()) {
                    $_SESSION['profile_setup'] = true;
                }

                echo json_encode(['success' => true, 'redirect' => 'profile-setup.php']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
            }
            break;

        case 'register':
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            if (empty($email) || empty($password)) {
                echo json_encode(['success' => false, 'message' => 'Email and password required']);
                exit;
            }
            
            $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Email already exists']);
                exit;
            }
            
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
            if ($stmt->execute([$email, $hashed_password])) {
                $_SESSION['user_id'] = $db->lastInsertId();
                echo json_encode(['success' => true, 'redirect' => 'profile-setup.php']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Registration failed']);
            }
            break;

        case 'logout':
            session_unset();
            session_destroy();
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000,
                    $params["path"], $params["domain"],
                    $params["secure"], $params["httponly"]
                );
            }
            echo json_encode(['success' => true]);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action: ' . $action]);
    }
    
} catch (Exception $e) {
    error_log("Auth API error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}
?>