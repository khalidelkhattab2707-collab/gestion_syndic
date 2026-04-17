<?php
class Router {
    public function run() {
        $url = isset($_GET['url']) ? $_GET['url'] : 'home';
        $url = filter_var(rtrim($url, '/'), FILTER_SANITIZE_URL);
        $url = explode('/', $url);

        $controllerName = ucfirst($url[0]) . 'Controller';
        $method = isset($url[1]) && !empty($url[1]) ? $url[1] : 'index';
        $params = array_slice($url, 2);

        $controllerFile = __DIR__ . '/../controllers/' . $controllerName . '.php';

        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            if (class_exists($controllerName)) {
                $controller = new $controllerName();
                if (method_exists($controller, $method)) {
                    call_user_func_array([$controller, $method], $params);
                } else {
                    $this->handleError("Méthode '$method' non trouvée dans $controllerName");
                }
            } else {
                $this->handleError("Classe $controllerName non trouvée");
            }
        } else {
            $this->handleError("Contrôleur non trouvé : $controllerName");
        }
    }

    private function handleError($message) {
        // Simple error handling
        echo "<h1>404 Not Found</h1>";
        echo "<p>$message</p>";
    }
}
?>