<?php require_once '../app/views/layout/header.php'; ?>

<main class="login-container">
    <div class="login-box">
        <h1>Connexion - Loisirs&Co</h1>

        <?php if (isset($errorMessage)): ?>
            <div class="error-message">
                <?= htmlspecialchars($errorMessage) ?>
            </div>
        <?php endif; ?>

        <form action="/auth/login" method="POST">
            <div class="form-group">
                <label for="identifier">Identifiant</label>
                <input type="text" id="identifier" name="identifier" required>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn-primary">Se connecter</button>
        </form>
    </div>
</main>

<?php require_once '../app/views/layout/footer.php'; ?>
