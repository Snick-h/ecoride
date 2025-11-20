

  <main class="container">
<h1>Contact</h1>
    <form id="contactForm" class="contact-form">
      <label>Nom<input type="text" name="name" required></label>
      <label>Email<input type="email" name="email" required></label>
      <label>Message<textarea name="message" rows="5" required></textarea></label>
      <button class="btn" type="submit">Envoyer</button>
    </form>
    <script>
      document.getElementById('contactForm')?.addEventListener('submit', (e)=>{e.preventDefault(); alert('Message envoyé (démo).'); e.target.reset();});
    </script>
  </main>


