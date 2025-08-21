<?php
session_start();
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['profile_setup'])) {
        header('Location: dashboard.php');
    } else {
        header('Location: profile-setup.php');
    }
} else {
    header('Location: login.php');
}
exit;
?>