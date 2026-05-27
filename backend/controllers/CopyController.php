<?php
require_once __DIR__ . '/../models/CopyModel.php';
require_once __DIR__ . '/../core/AuthMiddleware.php';

class CopyController {
    private $model;

    public function __construct() {
        $this->model = new CopyModel();
    }

    public function index() {
        isAuthenticated();
        echo json_encode($this->model->getAll());
    }

    public function create() {
        hasRole(['admin', 'employee']);
        $data = json_decode(file_get_contents('php://input'), true);
        $movie_id = (int)($data['movie_id'] ?? 0);
        $reference = $data['internal_reference'] ?? null;

        if ($movie_id <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'movie_id est requis']);
            return;
        }

        if ($this->model->create($movie_id, $reference)) {
            http_response_code(201);
            echo json_encode(['message' => 'Copie ajoutée']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur lors de l\'ajout']);
        }
    }

    public function updateStatus($id) {
        hasRole(['admin', 'employee']);
        $data = json_decode(file_get_contents('php://input'), true);
        $status = $data['status'] ?? '';

        if (!$status) {
            http_response_code(400);
            echo json_encode(['error' => 'Le statut est requis (available, rented, inactive)']);
            return;
        }

        $existing = $this->model->getById($id);
        if (!$existing) {
            http_response_code(404);
            echo json_encode(['error' => 'Copie non trouvée']);
            return;
        }

        if ($this->model->updateStatus($id, $status)) {
            echo json_encode(['message' => 'Statut mis à jour']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur lors de la mise à jour']);
        }
    }
}