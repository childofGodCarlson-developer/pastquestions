<?php

class UrlHelper {
    private static $basePath = null;
    
    public static function init() {
        $config = require __DIR__ . '/../config/app.php';
        $baseUrl = parse_url($config['base_url'], PHP_URL_PATH);
        self::$basePath = rtrim($baseUrl, '/');
    }
    
    public static function base($path = '') {
        if (self::$basePath === null) {
            self::init();
        }
        
        $path = ltrim($path, '/');
        return self::$basePath . ($path ? '/' . $path : '');
    }
    
    public static function to($path) {
        return self::base($path);
    }
}

// Initialize on load
UrlHelper::init();
