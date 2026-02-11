<?php
session_start();
require_once 'config/database.php';

// Simple routing
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// Load Controller based on page
switch ($page) {
    case 'auth':
        require_once 'controllers/Auth.php';
        $controller = new Auth();
        break;
    case 'anggota':
        require_once 'controllers/Anggota.php';
        $controller = new Anggota();
        break;
    case 'buku':
        require_once 'controllers/Buku.php';
        $controller = new Buku();
        break;
    case 'peminjam':
        require_once 'controllers/Peminjam.php';
        $controller = new Peminjam();
        break;
    default:
        // Default to dashboard or login if not logged in
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?page=auth&action=login");
            exit();
        }
        require_once 'views/dashboard.php';
        exit();
}

// Execute action
if (method_exists($controller, $action)) {
    $controller->$action();
} else {
    echo "Action $action not found in controller $page";
}
?>
