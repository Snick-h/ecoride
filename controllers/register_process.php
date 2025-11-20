<?php
/**
 * Contrôleur d'inscription
 * Valide les données du formulaire register.php et insère l'utilisateur en base de données
 */

// Démarrer la session si elle n'existe pas
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inclure la configuration et la BD
require_once __DIR__ . '/../config/config.php';

// Initialiser la réponse
$response = [
    'success' => false,
    'message' => '',
    'errors' => []
];

// Vérifier que c'est une requête POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    $response['message'] = 'Méthode non autorisée';
    echo json_encode($response);
    exit;
}

// Récupérer et nettoyer les données du formulaire
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

// === VALIDATION ===

// Vérifier que les champs ne sont pas vides
if (empty($name)) {
    $response['errors']['name'] = 'Le nom est requis';
}

if (empty($email)) {
    $response['errors']['email'] = 'L\'email est requis';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $response['errors']['email'] = 'Format d\'email invalide';
}

if (empty($password)) {
    $response['errors']['password'] = 'Le mot de passe est requis';
} elseif (strlen($password) < PASSWORD_MIN_LENGTH) {
    $response['errors']['password'] = 'Le mot de passe doit contenir au moins ' . PASSWORD_MIN_LENGTH . ' caractères';
}

// Si des erreurs existent, retourner une réponse d'erreur
if (!empty($response['errors'])) {
    http_response_code(400);
    $response['message'] = 'Validation échouée';
    echo json_encode($response);
    exit;
}

// === CONNEXION À LA BD ===

try {
    $pdo = getPDO();
} catch (PDOException $e) {
    http_response_code(500);
    $response['message'] = 'Erreur de connexion à la base de données';
    // En production, ne pas afficher le détail de l'erreur
    if (APP_ENV === 'development') {
        $response['errors']['database'] = $e->getMessage();
    }
    echo json_encode($response);
    exit;
}

// === VÉRIFIER SI L'EMAIL EXISTE DÉJÀ ===

try {
    $stmt = $pdo->prepare('SELECT * FROM utilisateur WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    
    if ($stmt->rowCount() > 0) {
        http_response_code(409); // Conflict
        $response['message'] = 'Cet email est déjà utilisé';
        $response['errors']['email'] = 'Un utilisateur avec cet email existe déjà';
        echo json_encode($response);
        exit;
    }
} catch (PDOException $e) {
    http_response_code(500);
    $response['message'] = 'Erreur lors de la vérification de l\'email';
    if (APP_ENV === 'development') {
        $response['errors']['database'] = $e->getMessage();
    }
    echo json_encode($response);
    exit;
}

// === HASHER LE MOT DE PASSE ===

$hashedPassword = password_hash($password, PASSWORD_HASH_ALGO);

// === RÉCUPÉRER OU CRÉER LE RÔLE 'user' ===

try {
    // Chercher le rôle 'user'
    $stmtRole = $pdo->prepare('SELECT role_id FROM role WHERE LOWER(libelle) = LOWER(?)');
    $stmtRole->execute(['user']);
    $roleResult = $stmtRole->fetch();
    
    if (!$roleResult) {
        // Le rôle n'existe pas, le créer
        $stmtInsertRole = $pdo->prepare('INSERT INTO role (libelle) VALUES (?)');
        $stmtInsertRole->execute(['user']);
        $roleId = $pdo->lastInsertId();
    } else {
        $roleId = $roleResult['role_id'];
    }
} catch (PDOException $e) {
    http_response_code(500);
    $response['message'] = 'Erreur lors de la récupération ou création du rôle';
    if (APP_ENV === 'development') {
        $response['errors']['database'] = $e->getMessage();
    }
    echo json_encode($response);
    exit;
}

// === INSÉRER L'UTILISATEUR EN BASE ===

try {
    $stmt = $pdo->prepare(
        'INSERT INTO utilisateur (nom, email, password, role_id) 
         VALUES (?, ?, ?, ?)'
    );
    
    $stmt->execute([$name, $email, $hashedPassword, $roleId]);
    
    $userId = $pdo->lastInsertId();
    
    // === SUCCÈS ===
    
    http_response_code(201); // Created
    $response['success'] = true;
    $response['message'] = 'Inscription réussie ! Vous êtes maintenant connecté.';
    $response['user_id'] = $userId;
    
} catch (PDOException $e) {
    http_response_code(500);
    $response['message'] = 'Erreur lors de l\'inscription';
    if (APP_ENV === 'development') {
        $response['errors']['database'] = $e->getMessage();
    }
    echo json_encode($response);
    exit;
}

// Retourner la réponse JSON
header('Content-Type: application/json');
echo json_encode($response);
exit;
