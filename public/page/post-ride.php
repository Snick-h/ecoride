

  <main class="container">
<h1>Publier un trajet</h1>
    <form id="postRide" class="contact-form">
      <label>Départ<input type="text" name="from" required></label>
      <label>Arrivée<input type="text" name="to" required></label>
      <label>Date et heure<input type="datetime-local" name="datetime" required></label>
      <label>Places disponibles<input type="number" name="seats" min="1" max="8" value="3" required></label>
      <label>Prix (€)<input type="number" name="price" min="0" step="0.5" required></label>
      <button class="btn" type="submit">Publier</button>
    </form>
    <script>
      document.getElementById('postRide')?.addEventListener('submit', (e) => {
        e.preventDefault(); alert('Trajet publié (démo). Remplacez par fetch POST vers votre API.'); e.target.reset();
      });
    </script>
  </main>

