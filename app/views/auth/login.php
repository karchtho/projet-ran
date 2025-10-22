<main id="login-container">

  <?php if (isset($errorMessage)): ?>
    <div class="error-message">
      <?= htmlspecialchars($errorMessage) ?>
    </div>
  <?php endif; ?>
  <div id="login-box">
    <h1>Connexion</h1>
    <p class="caption">
      Veuillez vous identifier pour accéder aux fonctionnalités administrateur
    </p>

    <form action="/auth/login" method="POST">

      <div class="form-group">
        <label for="userName">Votre identifiant :</label>
        <input type="text" id="userName" name="userName" required placeholder="Identifiant">
      </div>

      <div class="form-group">
        <label for="userPass">Votre mot de passe :</label>
        <input type="password" id="userPass" name="userPass" required placeholder="Mot de passe">
      </div>

      <button type="submit" class="cta cta-primary">Connexion</button>
    </form>
  </div>

</main>