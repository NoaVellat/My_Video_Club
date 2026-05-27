<?php
require_once __DIR__ . '/../models/RentalModel.php';
require_once __DIR__ . '/../models/CopyModel.php';
require_once __DIR__ . '/../core/AuthMiddleware.php';

class RentalController {
    private $rentalModel;
    private $copyModel;

    public function __construct() {
        $this->rentalModel = new RentalModel();
        $this->copyModel = new CopyModel();
    }

    public function index() {
        isAuthenticated();
        echo json_encode($this->rentalModel->getAll());
    }

    public function create() {
        hasRole(['admin', 'employee']);
        $data = json_decode(file_get_contents('php://input'), true);
        
        $customer_id = (int)($data['customer_id'] ?? 0);
        $copy_id     = (int)($data['copy_id'] ?? 0);
        $due_at      = $data['due_at'] ?? null; // format YYYY-MM-DD

        if ($customer_id <= 0 || $copy_id <= 0 || !$due_at) {
            http_response_code(400);
            echo json_encode(['error' => 'customer_id, copy_id et due_at sont requis']);
            return;
        }

        // 1) Vérifier que la copie existe et est disponible
        $copy = $this->copyModel->getById($copy_id);
        if (!$copy) {
            http_response_code(404);
            echo json_encode(['error' => 'Copie non trouvée']);
            return;
        }
        if ($copy['status'] !== 'available') {
            http_response_code(400);
            echo json_encode(['error' => 'Copie non disponible (déjà louée ou inactive)']);
            return;
        }

        // 2) Vérifier si une location ongoing existe déjà (double sécurité)
        if ($this->rentalModel->isCopyRented($copy_id)) {
            http_response_code(400);
            echo json_encode(['error' => 'Cette copie est déjà en location']);
            return;
        }

        $rented_at = date('Y-m-d');
        $result = $this->rentalModel->create($customer_id, $copy_id, $rented_at, $due_at);
        
        if ($result) {
            // Marquer la copie comme louée
            $this->copyModel->updateStatus($copy_id, 'rented');
            http_response_code(201);
            echo json_encode(['message' => 'Location créée']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur lors de la création']);
        }
    }

    public function returnRental($id) {
        hasRole(['admin', 'employee']);
        $returned_at = date('Y-m-d');
        
        // Récupérer l'ID de la copie avant de modifier la location
        $stmt = Database::getConnection()->prepare("SELECT copy_id FROM rentals WHERE id = ? AND status = 'ongoing'");
        $stmt->execute([$id]);
        $rental = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$rental) {
            http_response_code(404);
            echo json_encode(['error' => 'Location non trouvée ou déjà retournée']);
            return;
        }
        $copy_id = $rental['copy_id'];

        $result = $this->rentalModel->returnRental($id, $returned_at);
        if ($result) {
            // Remettre la copie en disponible
            $this->copyModel->updateStatus($copy_id, 'available');
            echo json_encode(['message' => 'Retour enregistré']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur lors du retour']);
        }
    }
}