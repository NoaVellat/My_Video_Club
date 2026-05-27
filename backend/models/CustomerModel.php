<?php
require_once __DIR__ . '/../core/Database.php';

class CustomerModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM customers ORDER BY last_name, first_name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM customers WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($firstName, $lastName, $phone, $email) {
        $stmt = $this->pdo->prepare("INSERT INTO customers (first_name, last_name, phone, email) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$firstName, $lastName, $phone, $email]);
    }

    public function update($id, $firstName, $lastName, $phone, $email) {
        $stmt = $this->pdo->prepare("UPDATE customers SET first_name=?, last_name=?, phone=?, email=? WHERE id=?");
        return $stmt->execute([$firstName, $lastName, $phone, $email, $id]);
    }

    public function delete($id) {
        // Vérifier si le client a des locations en cours
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM rentals WHERE customer_id = ? AND status = 'ongoing'");
        $stmt->execute([$id]);
        if ($stmt->fetchColumn() > 0) {
            return false; // ne peut pas supprimer un client avec des locations en cours
        }
        $stmt = $this->pdo->prepare("DELETE FROM customers WHERE id = ?");
        return $stmt->execute([$id]);
    }
}