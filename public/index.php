<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
// Pour simuler un utilisateur admin en développement, décommente la ligne suivante :
// $_SESSION['role'] = 'admin';
// ne pas détruire la session ici
?>

<!-- index.html -->
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>EcoRide</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>

    <?php
    $includesDir = __DIR__ . '/../includes';
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'user') {
      include $includesDir . '/navbarLogin.php';
    } else {
      include $includesDir . '/navbar.php';
    }
    ?>

  <main class="container">
<?php
// Router simple par query string ?page=...
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
switch ($page) {
    case 'rides':
      include __DIR__ . '/page/rides.php';
        break;
    case 'contact':
      include __DIR__ . '/page/contact.php';
        break;
    case 'login':
      include __DIR__ . '/page/login.php';
        break;
    case 'register':
      include __DIR__ . '/page/register.php';
        break;
    case 'admin':
      include __DIR__ . '/page/dashboard.php';
        break;
    case 'about':
      include __DIR__ . '/page/about.php';
      break;
    case 'my-rides':
      include __DIR__ . '/page/my-rides.php';
      break;
    case 'post-ride':
      include __DIR__ . '/page/post-ride.php';
      break;
    default:
        // page d'accueil intégrée
        ?>
<?php if (isset($_GET['logged_out'])): ?>
  <div class="alert success">Vous êtes déconnecté.</div>
<?php endif; ?>
    <section class="hero">
      <h1>Ensemble réduisons notre empreinte carbone</h1>
      <p class="Presentation">Bienvenue sur EcoRide et une plateforme de covoiturage éco-responsable. Objectif, réduire notre impact environnemental et baisser les émissions de CO2.</p>
      <p>Trouvez ou proposez un trajet près de chez vous.</p>
      <a class="btn" href="?page=rides">Rechercher un trajet</a>
    </section>

    <section class="features grid grid-3">
      <div class="card"><h3>Trajets partagés</h3><p>Trouvez facilement un covoiturage.</p></div>
      <div class="card"><h3>Sécurité</h3><p>Profils vérifiés & notes.</p></div>
      <div class="card"><h3>Économie</h3><p>Partagez les frais et réduisez le coût.</p></div>
    </section>
<?php
        break;
}
?>
  </main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

  <script src="js/main.js" defer></script>
</body>
</html>
