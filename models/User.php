<?php
class User {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // Login user
    public function login($username, $password) {
        try {
            $this->db->query('SELECT * FROM crendentiels1 WHERE Login = :login AND Password = :password');
            $this->db->bind(':login', $username);
            $this->db->bind(':password', $password);

            $row = $this->db->single();

            // Afficher des informations de débogage
            echo "<!-- Débogage User::login(): \n";
            echo "Username: $username\n";
            echo "Password: " . str_repeat('*', strlen($password)) . "\n";
            echo "Row count: " . ($this->db->rowCount() > 0 ? 'Trouvé' : 'Non trouvé') . "\n";
            echo "-->\n";

            if ($this->db->rowCount() > 0) {
                return $row;
            } else {
                return false;
            }
        } catch (Exception $e) {
            echo "Erreur lors de la connexion: " . $e->getMessage();
            return false;
        }
    }
}

