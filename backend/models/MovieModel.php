<?php
require_once __DIR__ . '/../core/Database.php';

class MovieModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    // Récupérer tous les films
    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM movies ORDER BY title");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupérer un film par son id
    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM movies WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Créer un film
    public function create($title, $description, $release_year, $genre) {
        $stmt = $this->pdo->prepare("INSERT INTO movies (title, description, release_year, genre) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$title, $description, $release_year, $genre]);
    }

    // Mettre à jour
    public function update($id, $title, $description, $release_year, $genre) {
        $stmt = $this->pdo->prepare("UPDATE movies SET title=?, description=?, release_year=?, genre=? WHERE id=?");
        return $stmt->execute([$title, $description, $release_year, $genre, $id]);
    }

    // Supprimer (seulement si aucune copie liée)
    public function delete($id) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM copies WHERE movie_id = ?");
        $stmt->execute([$id]);
        $count = $stmt->fetchColumn();
        if ($count > 0) {
            return false;
        }
        $stmt = $this->pdo->prepare("DELETE FROM movies WHERE id = ?");
        return $stmt->execute([$id]);
    }
}