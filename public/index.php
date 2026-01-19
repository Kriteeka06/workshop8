<?php
// Show errors for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../db.php';
require __DIR__ . '/../app/controllers/StudentController.php';

use Jenssegers\Blade\Blade;

// Blade setup
$views = __DIR__ . '/../app/views';
$cache = __DIR__ . '/../cache/views';

// Make sure the cache folder exists
if (!is_dir($cache)) {
    mkdir($cache, 0777, true);
}

$blade = new Blade($views, $cache);

// Create controller
$controller = new StudentController($conn, $blade);

// Routing
$page = $_GET['page'] ?? 'index';

switch ($page) {
    case 'create':
        $controller->create();
        break;

    case 'store':
        $controller->store();
        break;

    case 'edit':
        $controller->edit($_GET['id']);
        break;

    case 'update':
        $controller->update($_GET['id']);
        break;

    case 'delete':
        $controller->delete($_GET['id']);
        break;

    default:
        $controller->index();
}
