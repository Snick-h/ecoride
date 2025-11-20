<?php
/**
 * Contrôleur de connexion
 * Valide les identifiants et connecte l'utilisateur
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
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

// === VALIDATION ===

if (empty($email)) {
    $response['errors']['email'] = 'L\'email est requis';
}

if (empty($password)) {
    $response['errors']['password'] = 'Le mot de passe est requis';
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
    if (APP_ENV === 'development') {
        $response['errors']['database'] = $e->getMessage();
    }
    echo json_encode($response);
    exit;
}

// === RECHERCHER L'UTILISATEUR ===

try {
    $stmt = $pdo->prepare(
        'SELECT utilisateur_id, nom, email, password, role_id 
         FROM utilisateur 
         WHERE email = ? 
         LIMIT 1'
    );
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if (!$user) {
        // Utilisateur non trouvé
        http_response_code(401); // Unauthorized
        $response['message'] = 'Email ou mot de passe incorrect';
        echo json_encode($response);
        exit;
    }
    
    // DEBUG : afficher l'utilisateur trouvé
    $response['debug_user_found'] = true;
    $response['debug_user_id'] = $user['utilisateur_id'];
    $response['debug_user_email'] = $user['email'];
    $response['debug_hash_first_20'] = substr($user['password'], 0, 20);
} catch (PDOException $e) {
    http_response_code(500);
    $response['message'] = 'Erreur lors de la recherche de l\'utilisateur';
    if (APP_ENV === 'development') {
        $response['errors']['database'] = $e->getMessage();
    }
    echo json_encode($response);
    exit;
}

// === VÉRIFIER LE MOT DE PASSE ===

if (!password_verify($password, $user['password'])) {
    // Mot de passe incorrect
    http_response_code(401);
    $response['message'] = 'Email ou mot de passe incorrect';
    // Forcer l'affichage du debug
    $response['debug_hash'] = $user['password'];
    $response['debug_email'] = $email;
    $response['debug_password_input'] = $password;
    echo json_encode($response);
    exit;
}

// === SUCCÈS - CONNECTER L'UTILISATEUR ===

try {
    // Récupérer le rôle de l'utilisateur
    $stmtRole = $pdo->prepare('SELECT libelle FROM role WHERE role_id = ?');
    $stmtRole->execute([$user['role_id']]);
    $roleResult = $stmtRole->fetch();
    $roleLibelle = $roleResult ? $roleResult['libelle'] : 'user';
    
    // Régénérer l'ID de session pour éviter la fixation
    session_regenerate_id(true);
    
    // Sauvegarder les données de l'utilisateur en session
    $_SESSION['user_id'] = $user['utilisateur_id'];
    $_SESSION['name'] = $user['nom'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $roleLibelle;
    
    http_response_code(200);
    $response['success'] = true;
    $response['message'] = 'Connexion réussie ! Bienvenue ' . $user['nom'];
    $response['user_id'] = $user['utilisateur_id'];
    $response['role'] = $roleLibelle;
    
} catch (PDOException $e) {
    http_response_code(500);
    $response['message'] = 'Erreur lors de la connexion';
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