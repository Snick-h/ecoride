
    <main class="container">
<h1>Connexion</h1>
    <form id="loginForm" class="contact-form" method="POST" action="../../controllers/login_process.php">
      <label>Email<input type="email" name="email" required></label>
      <label>Mot de passe<input type="password" name="password" required></label>
      <button class="btn" type="submit">Se connecter</button>
    </form>
    <script>
      document.getElementById('loginForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const form = e.target;
        
        try {
          const formData = new FormData(form);
          // Utiliser un chemin relatif depuis le dossier public
          const response = await fetch('../../../controllers/login_process.php', {
            method: 'POST',
            body: formData
          });
          
          const data = await response.json();
          
          // Afficher la réponse complète dans la console
          console.log('Réponse serveur:', data);
          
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
            // Afficher aussi le debug s'il existe
            if (data.debug_user_found) {
              errorMsg += '\n\nDEBUG:\nUtilisateur trouvé: ' + data.debug_user_id + '\nEmail: ' + data.debug_user_email + '\nHash: ' + data.debug_hash_first_20;
            }
            if (data.debug_hash) {
              errorMsg += '\n\nDEBUG Hash complet: ' + data.debug_hash;
            }
            alert('❌ ' + errorMsg);
          }
        } catch (error) {
          alert('❌ Erreur réseau : ' + error.message);
        }
      });
    </script>
  </main>

