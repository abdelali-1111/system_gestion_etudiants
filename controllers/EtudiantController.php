<?php
class EtudiantController extends Controller {
    private $etudiantModel;

    public function __construct() {
        // Vérifier si la session est active
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Vérifier si l'utilisateur est connecté
        if (!isset($_SESSION['login'])) {
            // Rediriger vers la page de connexion
            header('Location: ' . URL . 'index.php?c=home');
            exit();
        }

        // Charger le modèle
        $this->etudiantModel = $this->model('Etudiant');
    }

    public function index() {
        // Afficher des informations de débogage
        echo "<!-- Débogage EtudiantController::index(): \n";
        echo "Session: " . (isset($_SESSION['login']) ? $_SESSION['login'] : 'Non connecté') . "\n";
        echo "-->\n";
        
        // Charger la vue
        $this->view('etudiant/index');
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Sanitize POST data
            $nom = trim($_POST['nom']);
            $math = floatval($_POST['math']);
            $informatique = floatval($_POST['informatique']);

            // Validate data
            if (!empty($nom) && $math >= 0 && $informatique >= 0) {
                if ($this->etudiantModel->add($nom, $math, $informatique)) {
                    $data = [
                        'success' => 'Étudiant ajouté avec succès !'
                    ];
                } else {
                    $data = [
                        'error' => 'Une erreur est survenue lors de l\'ajout de l\'étudiant.'
                    ];
                }
            } else {
                $data = [
                    'error' => 'Veuillez remplir tous les champs.'
                ];
            }
            $this->view('etudiant/index', $data);
        } else {
            $this->redirect('c=etudiant');
        }
    }

    public function liste() {
        $etudiants = $this->etudiantModel->getAll();
        $data = [
            'etudiants' => $etudiants
        ];
        $this->view('etudiant/liste', $data);
    }

    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Sanitize POST data
            $nom = trim($_POST['nom']);
            $math = floatval($_POST['math']);
            $info = floatval($_POST['info']);

            // Validate data
            if (!empty($nom) && $math >= 0 && $info >= 0) {
                if ($this->etudiantModel->update($id, $nom, $math, $info)) {
                    $this->redirect('c=etudiant&m=liste');
                } else {
                    $data = [
                        'error' => 'Une erreur est survenue lors de la mise à jour de l\'étudiant.'
                    ];
                    $this->view('etudiant/edit', $data);
                }
            } else {
                $data = [
                    'error' => 'Veuillez remplir tous les champs.'
                ];
                $this->view('etudiant/edit', $data);
            }
        } else {
            $etudiant = $this->etudiantModel->getById($id);
            if ($etudiant) {
                $data = [
                    'etudiant' => $etudiant
                ];
                $this->view('etudiant/edit', $data);
            } else {
                $this->redirect('c=etudiant&m=liste');
            }
        }
    }

    public function delete($id) {
        if ($this->etudiantModel->delete($id)) {
            $this->redirect('c=etudiant&m=liste');
        } else {
            $data = [
                'error' => 'Une erreur est survenue lors de la suppression de l\'étudiant.'
            ];
            $this->view('etudiant/liste', $data);
        }
    }

    // Renommer la méthode view en viewStudent pour éviter le conflit
    public function viewStudent($id) {
        $etudiant = $this->etudiantModel->getById($id);
        if ($etudiant) {
            // Create Etudiant object for calculations
            $etudiantObj = new Etudiant();
            $etudiantObj->init($etudiant['Nom'], $etudiant['Maths'], $etudiant['Informatique']);
            
            $data = [
                'etudiant' => $etudiant,
                'moyenne' => $etudiantObj->moyenne(),
                'observation' => $etudiantObj->observation()
            ];
            $this->view('etudiant/view', $data);
        } else {
            $this->redirect('c=etudiant&m=liste');
        }
    }
}

