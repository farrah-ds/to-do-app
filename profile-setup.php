<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Setup - To-Do App</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/components.css">
    <link rel="stylesheet" href="css/profile.css">
</head>
<body>
    <div class="profile-container">
        <div class="profile-card">
            <h1 class="profile-title">Complete Your Profile</h1>
            
            <form id="profileForm">
                <div class="avatar-selection">
                    <label class="form-label">Choose Your Avatar</label>
                    <div class="avatar-grid">
                        <label class="avatar-option">
                            <input type="radio" name="avatar" value="avatar-1.jpg" required>
                            <img src="assets/avatars/avatar-1.jpg" alt="Avatar 1">
                        </label>
                        <label class="avatar-option">
                            <input type="radio" name="avatar" value="avatar-2.jpg" required>
                            <img src="assets/avatars/avatar-2.jpg" alt="Avatar 2">
                        </label>
                        <label class="avatar-option">
                            <input type="radio" name="avatar" value="avatar-3.jpg" required>
                            <img src="assets/avatars/avatar-3.jpg" alt="Avatar 3">
                        </label>
                        <label class="avatar-option">
                            <input type="radio" name="avatar" value="avatar-4.jpg" required>
                            <img src="assets/avatars/avatar-4.jpg" alt="Avatar 4">
                        </label>
                        <label class="avatar-option">
                            <input type="radio" name="avatar" value="avatar-5.jpg" required>
                            <img src="assets/avatars/avatar-5.jpg" alt="Avatar 5">
                        </label>
                        <label class="avatar-option">
                            <input type="radio" name="avatar" value="avatar-6.jpg" required>
                            <img src="assets/avatars/avatar-6.jpg" alt="Avatar 6">
                        </label>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="full_name" class="form-label">Full Name</label>
                    <input type="text" id="full_name" name="full_name" class="form-input" required placeholder="Enter your full name">
                </div>
                
                <div class="form-group">
                    <label for="position" class="form-label">Position</label>
                    <input type="text" id="position" name="position" class="form-input" required placeholder="Enter your position">
                </div>
                
                <div class="button-group">
                    <button type="button" class="btn btn-secondary" onclick="window.location.href='dashboard.php'">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
    
    <script src="js/utils.js"></script>
    <script src="js/profile.js"></script>
</body>
</html>