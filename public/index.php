<?php
session_start();

// ================= REQUIRE =================
require_once __DIR__ . '/../app/controllers/ParkingController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

// ================= AMBIL ACTION =================
$action = $_GET['action'] ?? '';

// ================= AUTH =================
$auth = new AuthController();

// ================= PROTEK LOGIN =================
if (!isset($_SESSION['login']) && $action != 'login') {
    header("Location: ?action=login");
    exit;
}

// ================= ROUTING =================
switch ($action) {

    // ================= LOGIN =================
    case 'login':
        $auth->login();
        break;

    case 'logout':
        $auth->logout();
        break;

    // ================= OWNER =================
    case 'owner':

        if ($_SESSION['role'] != 'owner') {
            die("Akses ditolak!");
        }

        $controller = new ParkingController();
        $controller->owner(); // 🔥 pakai function owner (bukan index)

        break;

    // ================= AKSI PETUGAS =================
    case 'buka':

        if ($_SESSION['role'] != 'petugas') {
            header("Location: ?action=owner");
            exit;
        }

        $controller = new ParkingController();
        $controller->buka();
        break;

    // ================= DEFAULT =================
    default:

        // 🔥 redirect sesuai role
        if ($_SESSION['role'] == 'owner') {
            header("Location: ?action=owner");
            exit;
        }

        // PETUGAS
        $controller = new ParkingController();
        $controller->index();
        break;
}