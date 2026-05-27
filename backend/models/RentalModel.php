<?php
require_once __DIR__ . '/../core/Database.php';

class RentalModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    // Liste toutes les locations avec détails (client, film, copie)
    public function getAll() {
        $stmt = $this->pdo->query("
            SELECT r.*, 
                   c.first_name, c.last_name, c.email as customer_email,
                   m.title as movie_title,
                   cp.internal_reference
            FROM rentals r
            JOIN customers c ON r.customer_id = c.id
            JOIN copies cp ON r.copy_id = cp.id
            JOIN movies m ON cp.movie_id = m.id
            ORDER BY r.rented_at DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Créer une location (vérification de disponibilité à faire ailleurs)
    public function create($customer_id, $copy_id, $rented_at, $due_at) {
        $stmt = $this->pdo->prepare("
            INSERT INTO rentals (customer_id, copy_id, rented_at, due_at, status) 
            VALUES (?, ?, ?, ?, 'ongoing')
        ");
        return $stmt->execute([$customer_id, $copy_id, $rented_at, $due_at]);
    }

    // Enregistrer le retour (update returned_at et status)
    public function returnRental($id, $returned_at) {
        $stmt = $this->pdo->prepare("
            UPDATE rentals 
            SET returned_at = ?, status = 'returned' 
            WHERE id = ? AND status = 'ongoing'
        ");
        return $stmt->execute([$returned_at, $id]);
    }

    // Vérifier si une copie est déjà louée (ongoing)
    public function isCopyRented($copy_id) {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) FROM rentals 
            WHERE copy_id = ? AND status = 'ongoing'
        ");
        $stmt->execute([$copy_id]);
        return $stmt->fetchColumn() > 0;
    }
}