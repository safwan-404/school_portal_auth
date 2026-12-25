<?php
/**
 * auth_check.php
 * Reusable middleware: any page that includes this file requires a logged in user.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
