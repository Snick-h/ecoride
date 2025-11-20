<?php
// includes/auth/logout.php
// Logique réutilisable pour détruire proprement la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vider les données de session
$_SESSION = [];

// Supprimer le cookie de session si utilisé
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'], $params['secure'], $params['httponly']
    );
}

// Détruire la session côté serveur
session_destroy();

// Rediriger vers la page d'accueil publique avec flag pour message
header('Location: /Ecoride/public/index.php?logged_out=1');
exit;
