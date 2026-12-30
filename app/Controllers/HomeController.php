<?php
class HomeController
{
    public function index(): void
    {
        echo "<p>Tu est dans le controlleur</p>";
        require dirname(__DIR__) . '/Views/home/index.php';
    }
}

?>