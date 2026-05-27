<?php
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/AuthMiddleware.php';

class DashboardController {
    public function stats() {
        isAuthenticated();
        $pdo = Database::getConnection();

        // Nombre de locations en cours
        $stmt = $pdo->query("SELECT COUNT(*) FROM rentals WHERE status = 'ongoing'");
        $ongoing = $stmt->fetchColumn();

        // Nombre de locations en retard (due_at < aujourd'hui et non retournées)
        $stmt = $pdo->query("SELECT COUNT(*) FROM rentals WHERE status = 'ongoing' AND due_at < CURDATE()");
        $late = $stmt->fetchColumn();

        // Top 3 films les plus loués
        $stmt = $pdo->query("
            SELECT m.title, COUNT(r.id) as rental_count
            FROM rentals r
            JOIN copies c ON r.copy_id = c.id
            JOIN movies m ON c.movie_id = m.id
            GROUP BY m.id
            ORDER BY rental_count DESC
            LIMIT 3
        ");
        $topMovies = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'ongoing_rentals' => (int)$ongoing,
            'late_rentals' => (int)$late,
            'top_movies' => $topMovies
        ]);
    }
}