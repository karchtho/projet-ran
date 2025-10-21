<main>
    <h1>Gestion des Activités</h1>

    <div class="activites-list">
        <?php if (!empty($activites)): ?>
            <?php foreach ($activites as $activite): ?>
                <div class="activite-card">
                    <h2><?= htmlspecialchars($activite['nom']) ?></h2>
                    <p><?= htmlspecialchars($activite['description']) ?></p>
                    <p><strong>Prix :</strong> <?= number_format($activite['prixUnitaire'], 2) ?> €</p>
                    <p><strong>Participants :</strong> <?= $activite['participants'] ?></p>
                    <p><strong>Séances :</strong> <?= $activite['nombreSeances'] ?></p>
                    <p><strong>Prochaine séance :</strong> <?= date('d/m/Y H:i', strtotime($activite['prochaine_seance'])) ?></p>
                    <a href="/activites/show/<?= $activite['id'] ?>">Voir les détails</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Aucune activité disponible.</p>
        <?php endif; ?>
    </div>
</main>