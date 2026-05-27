<?php
require_once __DIR__ . '/../models/MovieModel.php';
require_once __DIR__ . '/../core/AuthMiddleware.php';
require_once __DIR__ . '/../core/Database.php';

class MovieController {
    private $model;

    public function __construct() {
        $this->model = new MovieModel();
    }

    // GET /api/movies
    public function index() {
        isAuthenticated();
        echo json_encode($this->model->getAll());
    }

    // GET /api/movies/search?search=...
    public function search() {
        isAuthenticated();
        $search = $_GET['search'] ?? '';
        if (trim($search) === '') {
            echo json_encode($this->model->getAll());
            return;
        }
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT * FROM movies 
            WHERE title LIKE :search OR genre LIKE :search 
            ORDER BY title
        ");
        $stmt->execute(['search' => "%$search%"]);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    // GET /api/movies/:id
    public function show($id) {
        isAuthenticated();
        $movie = $this->model->getById($id);
        if (!$movie) {
            http_response_code(404);
            echo json_encode(['error' => 'Film non trouvé']);
            return;
        }
        echo json_encode($movie);
    }

    // POST /api/movies
    public function create() {
        hasRole(['admin', 'employee']);
        $data = json_decode(file_get_contents('php://input'), true);
        
        $title = trim($data['title'] ?? '');
        $description = trim($data['description'] ?? '');
        $year = isset($data['release_year']) ? (int)$data['release_year'] : null;
        $genre = trim($data['genre'] ?? '');

        if (empty($title)) {
            http_response_code(400);
            echo json_encode(['error' => 'Le titre est requis']);
            return;
        }

        if ($this->model->create($title, $description, $year, $genre)) {
            http_response_code(201);
            echo json_encode(['message' => 'Film ajouté']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur lors de l\'ajout']);
        }
    }

    // PUT /api/movies/:id
    public function update($id) {
        hasRole(['admin', 'employee']);
        $data = json_decode(file_get_contents('php://input'), true);
        
        $title = trim($data['title'] ?? '');
        $description = trim($data['description'] ?? '');
        $year = isset($data['release_year']) ? (int)$data['release_year'] : null;
        $genre = trim($data['genre'] ?? '');

        if (empty($title)) {
            http_response_code(400);
            echo json_encode(['error' => 'Le titre est requis']);
            return;
        }

        $existing = $this->model->getById($id);
        if (!$existing) {
            http_response_code(404);
            echo json_encode(['error' => 'Film non trouvé']);
            return;
        }

        if ($this->model->update($id, $title, $description, $year, $genre)) {
            echo json_encode(['message' => 'Film mis à jour']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur lors de la mise à jour']);
        }
    }

    // DELETE /api/movies/:id
    public function delete($id) {
        hasRole(['admin']);
        $existing = $this->model->getById($id);
        if (!$existing) {
            http_response_code(404);
            echo json_encode(['error' => 'Film non trouvé']);
            return;
        }

        if ($this->model->delete($id)) {
            echo json_encode(['message' => 'Film supprimé']);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Impossible de supprimer : des copies existent']);
        }
    }
}