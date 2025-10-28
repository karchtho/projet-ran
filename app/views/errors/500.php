<main class="error-page">
    <div class="error-container">
        <h1 class="error-code"><?= $errorCode ?></h1>
        <h2 class="error-title">Erreur serveur</h2>
        <p class="error-message"><?= htmlspecialchars($errorMessage) ?></p>
        
        <div class="error-actions">
            <a href="/" class="cta cta-secondary">Retour à l'accueil</a>
            <a href="javascript:history.back()" class="cta - cta-outline-secondary">Page précédente</a>
        </div>
        
        <?php if (isset($technicalDetails) && $technicalDetails): ?>
        <details class="technical-details" open>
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
    max-width: 800px;
}

.error-code {
    font-size: 6rem;
    color: var(--color-danger);
    margin: 0;
}

.error-title {
    font-size: 2rem;
    margin: 1rem 0;
}

.error-message {
    font-size: 1.6rem;
    color: black;
    margin: 1rem 0 2rem;
}

.error-actions {
    margin: 2rem 0;
    display: flex;
    gap: 1rem;
    justify-content: center;
}

/* .btn {
    padding: 0.75rem 1.5rem;
    border-radius: 4px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s;
} */

.btn-primary {
    background: #3498db;
    color: white;
}

.btn-primary:hover {
    background: #2980b9;
}

.btn-secondary {
    background: #95a5a6;
    color: white;
}

.btn-secondary:hover {
    background: #7f8c8d;
}

.technical-details {
    margin-top: 3rem;
    text-align: left;
    background: #fff3cd;
    padding: 1rem;
    border: 1px solid #ffc107;
    border-radius: 4px;
}

.technical-details summary {
    cursor: pointer;
    font-weight: bold;
    padding: 0.5rem;
    color: #856404;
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
    font-size: 1.4rem;
    max-height: 400px;
    overflow-y: auto;
}
</style>