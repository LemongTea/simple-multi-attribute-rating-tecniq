<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/functions.php';
function requireLogin() {
    if (empty($_SESSION['user'])) redirect('login.php');
}
function isLogin() { return !empty($_SESSION['user']); }
