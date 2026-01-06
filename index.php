<?php
session_start();

date_default_timezone_set('Africa/Douala');

require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Model.php';
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/core/Router.php';
require_once __DIR__ . '/core/Language.php';
require_once __DIR__ . '/core/UrlHelper.php';

// Initialize language
Language::init();

// Autoload models
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/models/' . $class . '.php',
        __DIR__ . '/controllers/' . $class . '.php',
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// Create router instance
$router = new Router();

// Load routes
require_once __DIR__ . '/routes/web.php';

// Dispatch routes
$router->dispatch();
