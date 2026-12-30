<?php

declare(strict_types=1);

echo "<p>Tu est dans l'index</p>";


// Implémente la classe Router
require_once __DIR__ . '/../app/Core/Router.php';

// Créé un objet de classe router
$router = new Router();

// Redirige vers le bon switch du router (URI)
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);




// echo "C'est efif qui fait rien<br><br><br>";

// echo "Yassin est trop nul<br><br>";

// echo "Yohan aussi<br><br>";

// echo "<p>Je teste les commande<br>
//           Ca dois marcher<p>";

?>