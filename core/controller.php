<?php
class Controller {
    // Load model
    public function model($model) {
        require_once 'models/' . $model . '.php';
        return new $model();
    }

    // Load view
    public function view($view, $data = []) {
        if (file_exists('views/' . $view . '.php')) {
            require_once 'views/' . $view . '.php';
        } else {
            die('View does not exist: ' . 'views/' . $view . '.php');
        }
    }

    // Redirect to another page
    public function redirect($url) {
        header('Location: ' . URL . 'index.php?' . $url);
        exit();
    }
}

