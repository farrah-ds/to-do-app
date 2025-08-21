<?php
session_start();
header('Content-Type: application/json');

try {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Not authenticated']);
        exit;
    }

    require_once '../config/database.php';
    
    $database = new Database();
    $db = $database->connect();
    if (!$db) {
        throw new Exception("Database connection failed");
    }

    $action = $_POST['action'] ?? $_GET['action'] ?? '';
    switch($action) {
        case 'save':
            $full_name = $_POST['full_name'] ?? '';
            $position = $_POST['position'] ?? '';
            $avatar = $_POST['avatar'] ?? '';
            if (empty($full_name) || empty($position) || empty($avatar)) {
                echo json_encode(['success' => false, 'message' => 'All fields are required']);
                exit;
            }
            
            $stmt = $db->prepare("SELECT id FROM user_profiles WHERE user_id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $existing = $stmt->fetch();
            
            if ($existing) {
                $stmt = $db->prepare("UPDATE user_profiles SET full_name = ?, position = ?, avatar = ? WHERE user_id = ?");
                $result = $stmt->execute([$full_name, $position, $avatar, $_SESSION['user_id']]);
            } else {
                $stmt = $db->prepare("INSERT INTO user_profiles (user_id, full_name, position, avatar) VALUES (?, ?, ?, ?)");
                $result = $stmt->execute([$_SESSION['user_id'], $full_name, $position, $avatar]);
            }
            
            if ($result) {
                $_SESSION['profile_setup'] = true;
                echo json_encode(['success' => true, 'name' => $full_name, 'redirect' => 'dashboard.php']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Profile save failed']);
            }
            break;

        case 'get':
            $stmt = $db->prepare("SELECT * FROM user_profiles WHERE user_id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $profile = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($profile) {
                echo json_encode(['success' => true, 'profile' => $profile]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Profile not found']);
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
    
} catch (Exception $e) {
    error_log("Profile API error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}
?>