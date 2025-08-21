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
        case 'add':
            $title = $_POST['title'] ?? '';
            $task_date = $_POST['task_date'] ?? '';
            $priority = $_POST['priority'] ?? '';
            
            if (empty($title) || empty($task_date) || empty($priority)) {
                echo json_encode(['success' => false, 'message' => 'All fields are required']);
                exit;
            }
            
            $today = date('Y-m-d');
            $status = ($task_date < $today) ? 'late' : 'ongoing';
            
            $stmt = $db->prepare("INSERT INTO tasks (user_id, title, task_date, priority, status) VALUES (?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$_SESSION['user_id'], $title, $task_date, $priority, $status])) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Task creation failed']);
            }
            break;
            
        case 'get':
            $date = $_GET['date'] ?? '';
            
            $today = date('Y-m-d');
            
            $cleanupStmt = $db->prepare("UPDATE tasks SET status = 'late' WHERE user_id = ? AND (status = '' OR status IS NULL)");
            $cleanupStmt->execute([$_SESSION['user_id']]);
            
            $updateStmt = $db->prepare("UPDATE tasks SET status = 'late' WHERE user_id = ? AND task_date < ? AND status = 'ongoing'");
            $updateStmt->execute([$_SESSION['user_id'], $today]);
            
            $sql = "SELECT * FROM tasks WHERE user_id = ?";
            $params = [$_SESSION['user_id']];
            
            if (!empty($date)) {
                $sql .= " AND task_date = ?";
                $params[] = $date;
            }
            
            $sql .= " ORDER BY task_date DESC, created_at DESC";
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode(['success' => true, 'tasks' => $tasks]);
            break;
            
        case 'update_status':
            $task_id = $_POST['task_id'] ?? '';
            $status = $_POST['status'] ?? '';
            
            if (empty($task_id) || empty($status)) {
                echo json_encode(['success' => false, 'message' => 'Task ID and status required']);
                exit;
            }
            
            $stmt = $db->prepare("SELECT status FROM tasks WHERE id = ? AND user_id = ?");
            $stmt->execute([$task_id, $_SESSION['user_id']]);
            $currentTask = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$currentTask) {
                echo json_encode(['success' => false, 'message' => 'Task not found']);
                exit;
            }
            
            $currentStatus = $currentTask['status'];
            if (empty($currentStatus)) {
                $currentStatus = 'late';
            }
            
            $newStatus = $status;
            if ($status === 'completed' && ($currentStatus === 'late' || empty($currentStatus))) {
                $newStatus = 'completed_late';
            } elseif ($status === 'ongoing' && $currentStatus === 'completed_late') {
                $newStatus = 'late';
            }
            
            $completed_at = ($newStatus === 'completed' || $newStatus === 'completed_late') ? date('Y-m-d H:i:s') : null;
            
            $stmt = $db->prepare("UPDATE tasks SET status = ?, completed_at = ? WHERE id = ? AND user_id = ?");
            
            if ($stmt->execute([$newStatus, $completed_at, $task_id, $_SESSION['user_id']])) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Status update failed']);
            }
            break;
            
        case 'delete':
            $task_id = $_POST['task_id'] ?? '';
            
            if (empty($task_id)) {
                echo json_encode(['success' => false, 'message' => 'Task ID required']);
                exit;
            }
            
            $stmt = $db->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
            
            if ($stmt->execute([$task_id, $_SESSION['user_id']])) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Task deletion failed']);
            }
            break;
            
        case 'delete_all':
            $stmt = $db->prepare("DELETE FROM tasks WHERE user_id = ?");
            
            if ($stmt->execute([$_SESSION['user_id']])) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Delete all failed']);
            }
            break;
            
        case 'clear_completed':
            $stmt = $db->prepare("UPDATE tasks SET status = 'ongoing', completed_at = NULL WHERE user_id = ? AND (status = 'completed' OR status = 'completed_late')");
            
            if ($stmt->execute([$_SESSION['user_id']])) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Clear completed failed']);
            }
            break;
            
        case 'stats':
            $today = date('Y-m-d');
            
            $cleanupStmt = $db->prepare("UPDATE tasks SET status = 'late' WHERE user_id = ? AND (status = '' OR status IS NULL)");
            $cleanupStmt->execute([$_SESSION['user_id']]);
            
            $updateStmt = $db->prepare("UPDATE tasks SET status = 'late' WHERE user_id = ? AND task_date < ? AND status = 'ongoing'");
            $updateStmt->execute([$_SESSION['user_id'], $today]);
            
            $stmt = $db->prepare("
                SELECT 
                    priority,
                    status,
                    COUNT(*) as count
                FROM tasks 
                WHERE user_id = ? 
                GROUP BY priority, status
            ");
            $stmt->execute([$_SESSION['user_id']]);
            $stats = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode(['success' => true, 'stats' => $stats]);
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
    
} catch (Exception $e) {
    error_log("Tasks API error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}
?>