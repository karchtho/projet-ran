<main class="error-page">
    <div class="error-container">
        <h1 class="error-code"><?= $errorCode ?></h1>
        <h2 class="error-title">Page introuvable</h2>
        <p class="error-message"><?= htmlspecialchars($errorMessage) ?></p>
        
        <div class="error-actions">
            <a href="/" class="btn btn-primary">Retour à l'accueil</a>
        </div>
        
        <?php if (isset($technicalDetails) && $technicalDetails): ?>
        <details class="technical-details">
            <summary>Détails techniques (debug)</summary>
            <div class="details-content">
                <p><strong>Type :</strong> <?= htmlspecialchars($technicalDetails['type']) ?></p>
                <p><strong>Message :</strong> <?= htmlspecialchars($technicalDetails['message']) ?></p>
                <p><strong>Fichier :</strong> <?= htmlspecialchars($technicalDetails['file']) ?>:<?= $technicalDetails['line'] ?></p>
                <pre class="stack-trace"><?= htmlspecialchars($technicalDetails['trace']) ?></pre>
            </div>
        </details>
        <?php endif; ?>
    </div>
</main>

<style>
.error-page {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 60vh;
    padding: 2rem;
}

.error-container {
    text-align: center;
    max-width: 600px;
}

.error-code {
    font-size: 6rem;
    color: #e74c3c;
    margin: 0;
}

.error-title {
    font-size: 2rem;
    margin: 1rem 0;
}

.error-message {
    font-size: 1.1rem;
    color: #666;
    margin: 1rem 0 2rem;
}

.error-actions {
    margin: 2rem 0;
}

.technical-details {
    margin-top: 3rem;
    text-align: left;
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 4px;
}

.technical-details summary {
    cursor: pointer;
    font-weight: bold;
    padding: 0.5rem;
}

.details-content {
    padding: 1rem;
    font-size: 0.9rem;
}

.stack-trace {
    background: #fff;
    padding: 1rem;
    border: 1px solid #ddd;
    border-radius: 4px;
    overflow-x: auto;
    font-size: 0.85rem;
}
</style>