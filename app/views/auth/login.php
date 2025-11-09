<main id="login-container">


  <div id="login-box">
    <h1>Connexion</h1>
    <p class="caption">
      Veuillez vous identifier
    </p>

    <form action="/auth/login" method="POST">

      <div class="form-group">
        <label for="username">Votre identifiant :</label>
        <input type="text" id="username" name="username" required placeholder="Identifiant">
      </div>

      <div class="form-group">
        <label for="userpass">Votre mot de passe :</label>
        <input type="password" id="userpass" name="userpass" required placeholder="Mot de passe">
      </div>
      <?php if (isset($errorMessage)): ?>
        <div class="error-message">
          <p><?= htmlspecialchars($errorMessage) ?></p>
        </div>
      <?php endif; ?>

      <button type="submit" class="cta cta-primary">Connexion</button>
    </form>
  </div>

</main>