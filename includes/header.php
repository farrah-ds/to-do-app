<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_SESSION['profile_setup']) && basename($_SERVER['PHP_SELF']) !== 'profile-setup.php') {
    header('Location: profile-setup.php');
    exit;
}

require_once 'config/database.php';
$database = new Database();
$db = $database->connect();

$user_profile = null;
if (isset($_SESSION['user_id'])) {
    $stmt = $db->prepare("SELECT * FROM user_profiles WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user_profile = $stmt->fetch(PDO::FETCH_ASSOC);
}

$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ucfirst(str_replace('-', ' ', $current_page)); ?> - To-Do App</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/components.css">
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
    <div class="dashboard-layout">
        <aside class="sidebar">
            <div class="sidebar-content">
                <div class="sidebar-header">
                    <h2>Dashboard</h2>
                </div>
            
                <div class="user-profile">
                    <img src="<?php echo $user_profile ? 'assets/avatars/' . $user_profile['avatar'] : 'assets/avatars/avatar-1.jpg'; ?>" 
                         alt="User Avatar" class="user-avatar" id="userAvatar">
                    <div class="user-details">
                        <div class="user-name" id="userName"><?php echo $user_profile ? $user_profile['full_name'] : 'Loading...'; ?></div>
                        <div class="user-position" id="userPosition"><?php echo $user_profile ? $user_profile['position'] : 'Loading...'; ?></div>
                    </div>
                </div>
            
                <nav class="sidebar-nav-container">
                    <ul class="sidebar-nav">
                        <li>
                            <a href="dashboard.php" class="<?php echo $current_page === 'dashboard' ? 'active' : ''; ?>">
                                <i class="fa-solid fa-house nav-icon"></i> Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="my-tasks.php" class="<?php echo $current_page === 'my-tasks' ? 'active' : ''; ?>">
                                <i class="fa-solid fa-list-check nav-icon"></i> My Task
                            </a>
                        </li>
                        <li>
                            <a href="completed-tasks.php" class="<?php echo $current_page === 'completed-tasks' ? 'active' : ''; ?>">
                                <i class="fa-solid fa-check-double nav-icon"></i> Completed Task
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
            <div class="sidebar-footer">
                <ul class="sidebar-nav">
                    <li class="logout">
                        <a href="#" id="logoutBtn">
                            <i class="fa-solid fa-right-from-bracket nav-icon"></i> Log Out
                        </a>
                    </li>
                </ul>
            </div>
        </aside>
        
        <main class="main-content">
            <header class="top-header">
                <button class="mobile-sidebar-toggle" id="mobileToggle">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <form class="search-form" id="searchTaskForm">
                    <button type="submit" class="search-button"><i class="fa-solid fa-magnifying-glass"></i></button>
                    <input type="text" class="search-input" placeholder="Search your task here...">
                </form>
                <div class="header-actions">
                    <div class="current-date" id="currentDate"></div>
                </div>
            </header>
            <div class="content-wrapper">