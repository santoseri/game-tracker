<?php
session_start();

// Remove only Xbox session data
unset($_SESSION['xbl_key'], $_SESSION['xbl_gamertag'], $_SESSION['xbl_avatar'], $_SESSION['xbl_score']);

// If PSN also disconnected, go to index
if (!isset($_SESSION['access_token'])) {
    session_destroy();
    header('Location: index.php');
} else {
    header('Location: dashboard.php');
}
exit;
