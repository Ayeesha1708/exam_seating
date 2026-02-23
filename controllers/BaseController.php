<?php

class BaseController
{
    protected function view($view, $data = [])
    {
        extract($data);
        $viewPath = __DIR__ . '/../views/' . $view . '.php';

        // Check if view file exists
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            // Debugging: show what was looked for
            die("View does not exist: " . htmlspecialchars($view) . "<br>Path: " . $viewPath);
        }
    }

    protected function redirect($url)
    {
        // Check if URL is absolute (http...) or relative
        if (filter_var($url, FILTER_VALIDATE_URL)) {
            header("Location: " . $url);
            exit;
        }

        // Internal redirect logic
        $basePath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));

        // Ensure $url starts with / if we are appending to basepath
        if (strpos($url, '/') !== 0) {
            $url = '/' . $url;
        }

        header("Location: " . $basePath . $url);
        exit;
    }

    // Check if user is logged in
    protected function checkAuth()
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
    }

    // Check if user is admin
    protected function checkAdmin()
    {
        $this->checkAuth();
        if ($_SESSION['role'] !== 'admin') {
            die("Access Denied");
        }
    }
}
