<?php

class Controller {
    protected function view($view, $data = []) {
        extract($data);
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("View not found: $view");
        }
    }

    protected function redirect($url) {
        // If URL doesn't start with http, use UrlHelper
        if (strpos($url, 'http') !== 0 && strpos($url, '/') === 0) {
            $url = UrlHelper::to($url);
        }
        header("Location: $url");
        exit;
    }

    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    protected function isAdmin() {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }

    protected function requireLogin() {
        if (!$this->isLoggedIn()) {
            $this->redirect('/login');
        }
    }

    protected function requireAdmin() {
        $this->requireLogin();
        if (!$this->isAdmin()) {
            $this->redirect('/');
        }
    }

    protected function hasActiveSubscription() {
        if (!isset($_SESSION['user_id'])) {
            return false;
        }
        
        if (isset($_SESSION['subscription_expiry'])) {
            return strtotime($_SESSION['subscription_expiry']) > time();
        }
        
        return false;
    }
}
