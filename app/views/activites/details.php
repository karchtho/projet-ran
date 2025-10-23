<main>

    <div class="container">
        <div class="activites-list row g-5">
            <div class="col-12 col-lg-6">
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
                        <div class="cta-group">
                            <button class="cta cta-secondary" <?= $activite['id'] ?>>Modifier</button>
                            <button class="cta cta-danger" <?= $activite['id'] ?>>Supprimer</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-6">
            <h2>Séances à venir</h2>
            <?php if (!empty($seancesAVenir)): ?>
                <ul>
                    <?php foreach ($seancesAVenir as $seance): ?>
                        <li>
                            <strong><?= date('d/m/Y', strtotime($seance['date'])) ?></strong> -
                            <?= $seance['heureDebut'] ?> à <?= $seance['heureFin'] ?> -
                            <?= $seance['lieu'] ?> -
                            <?= $seance['participants'] ?>/<?= $seance['maxParticipants'] ?> participants
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Aucune séance à venir pour le moment.</p>
            <?php endif; ?>

            <h2>Séances passées</h2>
            <?php if (!empty($seancesPassees)): ?>
                <ul>
                    <?php foreach ($seancesPassees as $seance): ?>
                        <li>
                            <strong><?= date('d/m/Y', strtotime($seance['date'])) ?></strong> -
                            <?= $seance['heureDebut'] ?> à <?= $seance['heureFin'] ?> -
                            <?= $seance['lieu'] ?> -
                            <?= $seance['participants'] ?>/<?= $seance['maxParticipants'] ?> participants
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Aucune séance passée.</p>
            <?php endif; ?>
        </div>

    </div>
    </div>

</main>