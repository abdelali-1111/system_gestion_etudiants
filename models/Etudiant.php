<?php
class Etudiant {
    private $db;
    public $nom;
    private $math;
    private $info;

    public function __construct() {
        $this->db = new Database();
    }

    // Initialize with values
    public function init($nom, $math, $info) {
        $this->nom = $nom;
        $this->math = $math;
        $this->info = $info;
        return $this;
    }

    // Magic setter
    public function __set($name, $value) {
        $this->$name = $value;
    }

    // Magic getter
    public function __get($name) {
        return $this->$name;
    }

    // Convert to array
    public function toArray() {
        return [
            'nom' => $this->nom,
            'math' => $this->math,
            'info' => $this->info,
        ];
    }

    // Calculate average
    public function moyenne() {
        return ($this->math + $this->info) / 2;
    }

    // Get observation
    public function observation() {
        return $this->moyenne() >= 10 ? "Votre admission a été retenue" : "Votre admission n'a pas été retenue";
    }

    // Get all students
    public function getAll() {
        try {
            $this->db->query('SELECT * FROM notes1 WHERE deleted = 0 OR deleted IS NULL');
            return $this->db->resultSet();
        } catch (Exception $e) {
            echo "Erreur lors de la récupération des étudiants: " . $e->getMessage();
            return [];
        }
    }

    // Get student by ID
    public function getById($id) {
        try {
            $this->db->query('SELECT * FROM notes1 WHERE ID = :id AND (deleted = 0 OR deleted IS NULL)');
            $this->db->bind(':id', $id);
            return $this->db->single();
        } catch (Exception $e) {
            echo "Erreur lors de la récupération de l'étudiant: " . $e->getMessage();
            return null;
        }
    }

    // Add new student
    public function add($nom, $math, $info) {
        try {
            $this->db->query('INSERT INTO notes1 (Nom, Maths, Informatique) VALUES (:nom, :math, :info)');
            $this->db->bind(':nom', $nom);
            $this->db->bind(':math', $math);
            $this->db->bind(':info', $info);
            return $this->db->execute();
        } catch (Exception $e) {
            echo "Erreur lors de l'ajout de l'étudiant: " . $e->getMessage();
            return false;
        }
    }

    // Update student
    public function update($id, $nom, $math, $info) {
        try {
            $this->db->query('UPDATE notes1 SET Nom = :nom, Maths = :math, Informatique = :info WHERE ID = :id');
            $this->db->bind(':id', $id);
            $this->db->bind(':nom', $nom);
            $this->db->bind(':math', $math);
            $this->db->bind(':info', $info);
            return $this->db->execute();
        } catch (Exception $e) {
            echo "Erreur lors de la mise à jour de l'étudiant: " . $e->getMessage();
            return false;
        }
    }

    // Delete student (soft delete)
    public function delete($id) {
        try {
            $this->db->query('UPDATE notes1 SET deleted = 1 WHERE ID = :id');
            $this->db->bind(':id', $id);
            return $this->db->execute();
        } catch (Exception $e) {
            echo "Erreur lors de la suppression de l'étudiant: " . $e->getMessage();
            return false;
        }
    }
}

