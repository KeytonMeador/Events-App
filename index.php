<?php
// Main application router - handles all HTTP requests and directs them to appropriate controllers

require_once __DIR__ . '/config.php';

// Parse the requested URL path from the HTTP request
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Calculate the base directory path (e.g., /Events_App) where the application is installed
// This allows the app to work in subdirectories, not just at the root
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

// Remove the base path from the requested path
// Example: If requesting /Events_App/admin/login, extract just "admin/login"
if ($base && strpos($path, $base) === 0) {
    $path = substr($path, strlen($base));
}

// Clean up the path - remove leading/trailing slashes and index.php references
$path = trim($path, '/');
if ($path === 'index.php') {
    $path = '';
}

// Make the base path available to all views so links work correctly in any subdirectory
$_SERVER['APP_BASE'] = $base;

// Route the request to the appropriate controller based on the path

// Home page / list events
if ($path === '' || $path === 'index.php') {
    require __DIR__ . '/controllers/PublicController.php';
    $c = new PublicController();
    $c->listEvents();
    exit;
}

// Show single event details
if ($path === 'event') {
    require __DIR__ . '/controllers/PublicController.php';
    $c = new PublicController();
    $c->showEvent();
    exit;
}

// Register for an event
if ($path === 'register') {
    require __DIR__ . '/controllers/PublicController.php';
    $c = new PublicController();
    $c->register();
    exit;
}

// Admin routes - any path starting with "admin" goes to AdminController
$parts = explode('/', $path, 2);
if ($parts[0] === 'admin') {
    require __DIR__ . '/controllers/AdminController.php';
    $c = new AdminController();
    $action = $parts[1] ?? 'login';
    
    if ($action === '' || $action === 'login') {
        $c->login();
        exit;
    }
    if ($action === 'logout') {
        $c->logout();
        exit;
    }
    if ($action === 'events') {
        $c->events();
        exit;
    }
    if ($action === 'events-create') {
        $c->createEvent();
        exit;
    }
    if ($action === 'events-edit') {
        $c->editEvent();
        exit;
    }
    if ($action === 'events-delete') {
        $c->deleteEvent();
        exit;
    }
    if ($action === 'registrations') {
        $c->registrations();
        exit;
    }
}

// If no route matched, return 404 error
http_response_code(404);
echo "Not Found";

