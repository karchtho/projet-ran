<main>
    <div class="container">
        <div class="activites-list row g-5">
            <?php if (!empty($activites)): ?>
                <?php foreach ($activites as $activite): ?>
                    <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                        <div class="activite-card h-100">
                            <div class="activite-header">
                                <h2><?= htmlspecialchars($activite['nom']) ?></h2>
                                <?= $activite['icone'] ?>
                            </div>
                            <div class="activite-card-body">
                                <div class="activite-group">
                                    <img src="/assets/img/icons/euro.svg" alt="">
                                    <p>Coût : <?= number_format($activite['coutUnitaire'], 2) ?> €</p>
                                </div>
                                <div class="activite-group">
                                    <img src="/assets/img/icons/euro-outline.svg" alt="">
                                    <p>Prix : <?= number_format($activite['prixUnitaire'], 2) ?> €</p>
                                </div>
                                <div class="activite-group">
                                    <img src="/assets/img/icons/agenda.svg" alt="">
                                    <p>Prochaine séance : <br> <?= date('d/m/Y H:i', strtotime($activite['prochaine_seance'])) ?></p>
                                </div>
                            </div>
                            <div class="cta-group">
                            <a class="cta cta-secondary" href="/activites/show/<?= $activite['id'] ?>">Voir les détails</a>
                        </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Aucune activité disponible.</p>
            <?php endif; ?>
        </div>
    </div>
</main>