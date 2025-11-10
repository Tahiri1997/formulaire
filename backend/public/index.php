<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Gérer les requêtes OPTIONS (preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/../config/database.php';

// Fonction pour valider l'email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Fonction pour nettoyer les données
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Route API de test
if ($_SERVER['REQUEST_URI'] === '/api' || $_SERVER['REQUEST_URI'] === '/api/') {
    echo json_encode([
        'success' => true,
        'message' => '🚀 API PHP Formulaire - Version 1.0',
        'endpoints' => [
            'POST /api/contact' => 'Créer un nouveau contact',
            'GET /api/contacts' => 'Récupérer tous les contacts'
        ],
        'status' => 'Service actif',
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    exit();
}

// Route principale
$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

if ($requestMethod === 'POST' && strpos($requestUri, '/api/contact') !== false) {
    
    // Récupérer les données JSON
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validation des données
    $errors = [];
    
    if (empty($input['nom'])) {
        $errors[] = 'Le nom est requis';
    }
    
    if (empty($input['prenom'])) {
        $errors[] = 'Le prénom est requis';
    }
    
    if (empty($input['email'])) {
        $errors[] = 'L\'email est requis';
    } elseif (!validateEmail($input['email'])) {
        $errors[] = 'L\'email n\'est pas valide';
    }
    
    if (empty($input['commentaire'])) {
        $errors[] = 'Le commentaire est requis';
    }
    
    // S'il y a des erreurs de validation
    if (!empty($errors)) {
        echo json_encode([
            'success' => false,
            'message' => implode(', ', $errors)
        ]);
        exit();
    }
    
    // Nettoyer les données
    $nom = sanitizeInput($input['nom']);
    $prenom = sanitizeInput($input['prenom']);
    $email = sanitizeInput($input['email']);
    $commentaire = sanitizeInput($input['commentaire']);
    
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        // Préparer la requête SQL
        $query = "INSERT INTO contacts (nom, prenom, email, commentaire, date_creation) 
                  VALUES (:nom, :prenom, :email, :commentaire, NOW())";
        
        $stmt = $db->prepare($query);
        
        // Lier les paramètres
        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':prenom', $prenom);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':commentaire', $commentaire);
        
        // Exécuter la requête
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Message enregistré avec succès',
                'id' => $db->lastInsertId()
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Erreur lors de l\'enregistrement'
            ]);
        }
        
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Erreur de base de données: ' . $e->getMessage()
        ]);
    }
    
} elseif ($requestMethod === 'GET' && strpos($requestUri, '/api/contacts') !== false) {
    
    // Récupérer tous les contacts
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "SELECT id, nom, prenom, email, commentaire, date_creation 
                  FROM contacts 
                  ORDER BY date_creation DESC";
        
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'data' => $contacts,
            'count' => count($contacts)
        ]);
        
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Erreur de base de données: ' . $e->getMessage()
        ]);
    }
    
} else {
    // Route non trouvée
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'message' => 'Route non trouvée',
        'requested_uri' => $requestUri
    ]);
}
?>