<?php
require_once __DIR__ . '/../core/Database.php';

class CopyModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    // Liste toutes les copies avec le titre du film associé
    public function getAll() {
        $stmt = $this->pdo->query("
            SELECT c.*, m.title as movie_title 
            FROM copies c
            JOIN movies m ON c.movie_id = m.id
            ORDER BY m.title, c.id
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM copies WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Ajouter une copie pour un film donné
    public function create($movie_id, $internal_reference = null) {
        $stmt = $this->pdo->prepare("INSERT INTO copies (movie_id, status, internal_reference) VALUES (?, 'available', ?)");
        return $stmt->execute([$movie_id, $internal_reference]);
    }

    // Changer le statut d'une copie (available, rented, inactive)
    public function updateStatus($id, $status) {
        $allowed = ['available', 'rented', 'inactive'];
        if (!in_array($status, $allowed)) {
            return false;
        }
        $stmt = $this->pdo->prepare("UPDATE copies SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    // Compter les copies disponibles pour un film (utile pour l'affichage)
    public function countAvailableByMovie($movie_id) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM copies WHERE movie_id = ? AND status = 'available'");
        $stmt->execute([$movie_id]);
        return $stmt->fetchColumn();
    }
}