<?php
session_start();

// GET PAGE
$page = $_GET['page'] ?? 'dashboard';

// AUTH CHECK
$public_pages = ['login', 'login_process'];

if (!isset($_SESSION['user_id']) && !in_array($page, $public_pages)) {
    header("Location: index.php?page=login");
    exit;
}

// ROUTING
switch ($page) {

    // AUTH
    case 'login':
        require '../app/modules/auth/login.php';
        break;

    case 'login_process':
        require '../app/modules/auth/login_process.php';
        break;

    case 'logout':
        require '../app/modules/auth/logout.php';
        break;

    // PHARMACY
    case 'pharmacies':
        require '../app/modules/pharmacy/index.php';
        break;

    case 'pharmacy_create':
        require '../app/modules/pharmacy/create.php';
        break;

    case 'pharmacy_store':
        require '../app/modules/pharmacy/store.php';
        break;

    case 'pharmacy_delete':
        require '../app/modules/pharmacy/delete.php';
        break;

    // DASHBOARD
    case 'dashboard':
        require '../app/modules/dashboard/index.php';
        break;

    // MEDICINES
    case 'medicines':
        require '../app/modules/medicines/index.php';
        break;

    case 'medicines_create':
        require '../app/modules/medicines/create.php';
        break;

    case 'medicines_edit':
        require '../app/modules/medicines/edit.php';
        break;

    // SUPPLIERS
    case 'suppliers':
        require '../app/modules/suppliers/index.php';
        break;

    case 'suppliers_create':
        require '../app/modules/suppliers/create.php';
        break;

    case 'suppliers_edit':
        require '../app/modules/suppliers/edit.php';
        break;

    // PURCHASES
    case 'purchases':
        require '../app/modules/purchases/index.php';
        break;

    case 'purchases_create':
        require '../app/modules/purchases/create.php';
        break;

    // SALES (POS)
    case 'sales':
        require '../app/modules/sales/index.php';
        break;

    // USERS
    case 'users':
        require '../app/modules/users/index.php';
        break;

    case 'users_create':
        require '../app/modules/users/create.php';
        break;

    case 'users_store':
        require '../app/modules/users/store.php';
        break;

    case 'users_edit':
        require '../app/modules/users/edit.php';
        break;

    case 'users_update':
        require '../app/modules/users/update.php';
        break;

    default:
        echo "404 Page Not Found";
}
