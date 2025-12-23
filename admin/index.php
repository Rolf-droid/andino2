<?php
// Punto de entrada principal
require_once __DIR__ . '/app/Core/Autoloader.php';

use App\Core\Router;

// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Crear router
$router = new Router();

// Definir rutas
$router->add('index', 'AuthController', 'login');
$router->add('login', 'AuthController', 'login');
$router->add('logout', 'AuthController', 'logout');
$router->add('dashboard', 'DashboardController', 'index');
$router->add('pages/home', 'HomeController', 'index');
$router->add('pages/about', 'AboutController', 'index');
$router->add('pages/courses', 'CourseController', 'index');
$router->add('pages/team', 'TeamController', 'index');
$router->add('pages/testimonials', 'TestimonialController', 'index');

// Obtener URL actual
$url = $_SERVER['REQUEST_URI'];

// Si hay parámetros GET con 'action', usarlos
if (isset($_GET['action'])) {
    $url = '/admin/' . $_GET['action'];
}

// Dispatch
$router->dispatch($url);
?>
