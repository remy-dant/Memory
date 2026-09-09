<?php
class Controller {
    protected function render($view, $data = []) {
        extract($data);
        $viewFile = VIEW_PATH . '/' . $view . '.php';
        include VIEW_PATH . '/header.php';
        if (file_exists($viewFile)) include $viewFile;
        else echo "View not found: $viewFile";
        include VIEW_PATH . '/footer.php';
    }
    protected function redirect($route) {
        // Redirection relative compatible Plesk
        $scriptName = dirname($_SERVER['SCRIPT_NAME']);
        $baseUrl = rtrim($scriptName, '/');
        header('Location: ' . $baseUrl . '/?r=' . $route);
        exit;
    }
}
