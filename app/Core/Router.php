<?php
class Router {
    public function __construct()
    {}

    // Redirecte vers le bon Controlleur
    public function dispatch(string $uri, string $method)
    {
        $uri = trim($uri, '/');

        switch ($uri) {
            case "home":
                echo "<p>Tu est dans le routeur</p>";
                require_once __DIR__ . '/../Controllers/HomeController.php';
                $controller = new HomeController();
                $controller->index();
                
                break;

            // Si ce n'est pas une route connu, faire ça
            default:
                echo $uri."<br>";
                echo $method;
        }
    }
}
?>