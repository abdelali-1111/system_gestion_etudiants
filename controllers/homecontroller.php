<?php
class HomeController extends Controller {
    private $userModel;

    public function __construct() {
        // Vérifier si la session est active
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $this->userModel = $this->model('User');
    }

    public function index() {
        // Afficher des informations de débogage
        echo "<!-- Débogage HomeController::index(): \n";
        echo "Session: " . (isset($_SESSION['login']) ? $_SESSION['login'] : 'Non connecté') . "\n";
        echo "-->\n";
        
        // Check if user is already logged in
        if (isset($_SESSION['login'])) {
            $this->redirect('c=etudiant');
            return;
        }

        // Check if form is submitted
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['envoyer'])) {
            // Process form
            $username = trim($_POST['nom']);
            $password = trim($_POST['pass']);

            // Validate credentials
            if ($this->userModel->login($username, $password)) {
                // Create session
                $_SESSION['login'] = $username;
                
                // Afficher des informations de débogage
                echo "<!-- Débogage après login: \n";
                echo "Session: " . (isset($_SESSION['login']) ? $_SESSION['login'] : 'Non connecté') . "\n";
                echo "-->\n";
                
                $this->redirect('c=etudiant');
                return;
            } else {
                $data = [
                    'error' => 'Identifiant ou mot de passe incorrect'
                ];
                $this->view('home/index', $data);
            }
        } else {
            // Load form
            $this->view('home/index');
        }
    }

    public function logout() {
        // Unset all session values
        $_SESSION = [];

        // Destroy session
        session_destroy();

        // Redirect to login page
        $this->redirect('c=home');
    }
}

