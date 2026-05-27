<?php
require_once __DIR__ . '/../models/CustomerModel.php';
require_once __DIR__ . '/../core/AuthMiddleware.php';

class CustomerController {
    private $model;

    public function __construct() {
        $this->model = new CustomerModel();
    }

    public function index() {
        isAuthenticated();
        echo json_encode($this->model->getAll());
    }

    public function create() {
        hasRole(['admin', 'employee']);
        $data = json_decode(file_get_contents('php://input'), true);
        
        $firstName = trim($data['first_name'] ?? '');
        $lastName  = trim($data['last_name'] ?? '');
        $phone     = trim($data['phone'] ?? '');
        $email     = trim($data['email'] ?? '');

        if (empty($firstName) || empty($lastName)) {
            http_response_code(400);
            echo json_encode(['error' => 'Le prénom et le nom sont requis']);
            return;
        }

        if ($this->model->create($firstName, $lastName, $phone, $email)) {
            http_response_code(201);
            echo json_encode(['message' => 'Client ajouté']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur lors de l\'ajout']);
        }
    }

    public function update($id) {
        hasRole(['admin', 'employee']);
        $data = json_decode(file_get_contents('php://input'), true);
        
        $firstName = trim($data['first_name'] ?? '');
        $lastName  = trim($data['last_name'] ?? '');
        $phone     = trim($data['phone'] ?? '');
        $email     = trim($data['email'] ?? '');

        if (empty($firstName) || empty($lastName)) {
            http_response_code(400);
            echo json_encode(['error' => 'Le prénom et le nom sont requis']);
            return;
        }

        $existing = $this->model->getById($id);
        if (!$existing) {
            http_response_code(404);
            echo json_encode(['error' => 'Client non trouvé']);
            return;
        }

        if ($this->model->update($id, $firstName, $lastName, $phone, $email)) {
            echo json_encode(['message' => 'Client mis à jour']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur lors de la mise à jour']);
        }
    }

    public function delete($id) {
        hasRole(['admin']);
        $existing = $this->model->getById($id);
        if (!$existing) {
            http_response_code(404);
            echo json_encode(['error' => 'Client non trouvé']);
            return;
        }

        if ($this->model->delete($id)) {
            echo json_encode(['message' => 'Client supprimé']);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Impossible de supprimer : client a des locations en cours']);
        }
    }
}