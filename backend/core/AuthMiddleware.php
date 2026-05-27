<?php
function isAuthenticated() {
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Non authentifié']);
        exit;
    }
}

function hasRole($allowedRoles = ['admin']) {
    isAuthenticated();
    if (!in_array($_SESSION['user_role'], $allowedRoles)) {
        http_response_code(403);
        echo json_encode(['error' => 'Accès interdit']);
        exit;
    }
}