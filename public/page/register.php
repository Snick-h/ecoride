

  <main class="container">
<h1>Inscription</h1>
    <div id="registerMessage"></div>
    <div id="registerMessage"></div>
    <form id="registerForm" class="contact-form" method="POST" action="../../controllers/register_process.php">
      <label>Nom<input type="text" name="name" required></label>
      <label>Email<input type="email" name="email" required></label>
      <label>Mot de passe<input type="password" name="password" required></label>
      <button class="btn" type="submit">S'inscrire</button>
    </form>
    <script>
      document.getElementById('registerForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const form = e.target;
        const msgDiv = document.getElementById('registerMessage');
        
        try {
          const formData = new FormData(form);
          // Utiliser un chemin relatif depuis le dossier public
          const response = await fetch('../../../controllers/register_process.php', {
            method: 'POST',
            body: formData
          });
          
          const data = await response.json();
          
          if (data.success) {
            // Afficher alerte de succès
            alert('✅ ' + data.message);
            // Rediriger vers l'accueil avec le routeur
            window.location.href = '?page=home';
          } else {
            // Afficher les erreurs
            let errorMsg = data.message + '\n';
            if (data.errors && Object.keys(data.errors).length > 0) {
              errorMsg += Object.values(data.errors).join('\n');
            }
            alert('❌ ' + errorMsg);
          }
        } catch (error) {
          alert('❌ Erreur réseau : ' + error.message);
        }
      });
    </script>
  </main>


