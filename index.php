<?php
// Activer l'affichage complet des erreurs
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Définir les constantes de base
define('BASE_PATH', __DIR__);
define('URL', 'http://' . $_SERVER['HTTP_HOST'] . str_replace('index.php', '', $_SERVER['PHP_SELF']));

// Charger les fichiers de base
require_once 'config/config.php';
require_once 'core/Database.php';
require_once 'core/Controller.php';

// Démarrer la session
session_start();

// Afficher les informations de débogage
echo "<!-- Débogage: \n";
echo "URL: " . URL . "\n";
echo "Session: " . (isset($_SESSION['login']) ? $_SESSION['login'] : 'Non connecté') . "\n";
echo "-->\n";

// Déterminer le contrôleur et la méthode à partir des paramètres GET
$controller = isset($_GET['c']) ? ucfirst($_GET['c']) . 'Controller' : 'HomeController';
$method = isset($_GET['m']) ? $_GET['m'] : 'index';
$id = isset($_GET['id']) ? $_GET['id'] : null;

// Vérifier si le contrôleur existe
if (!file_exists('controllers/' . $controller . '.php')) {
    echo "Erreur: Le contrôleur '$controller' n'existe pas.";
    exit();
}

// Charger le contrôleur
require_once 'controllers/' . $controller . '.php';

// Vérifier si la classe existe
if (!class_exists($controller)) {
    echo "Erreur: La classe '$controller' n'existe pas.";
    exit();
}

$controllerInstance = new $controller();

// Vérifier si la méthode existe
if (!method_exists($controllerInstance, $method)) {
    echo "Erreur: La méthode '$method' n'existe pas dans le contrôleur '$controller'.";
    exit();
}

// Appeler la méthode avec l'ID si disponible
try {
    if ($id !== null) {
        $controllerInstance->$method($id);
    } else {
        $controllerInstance->$method();
    }
} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage();
}
?>

