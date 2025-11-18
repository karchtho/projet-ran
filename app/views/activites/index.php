<main>
  <div class="container">
    <div class="activites-list row g-4">
      <?php if (!empty($activites)): ?>
        <?php foreach ($activites as $activite): ?>
          <div class="col-12 col-md-6 col-lg-4 col-xl-3">
            <div class="activite-card h-100">
              <div class="activite-header">
                <h2><?= htmlspecialchars($activite['nomDisplay']) ?></h2>
                <i class="<?= htmlspecialchars($activite['icone'] ?? 'fa-solid fa-circle-question') ?>"></i>
              </div>
              <div class="activite-card-body" style="--bg-image:url(<?= htmlspecialchars($activite['photo'] ?? '/assets/img/photos/activite-placehholder.png') ?>);">

                <?php if ($user['role'] === 'admin'): ?>
                  <div class="activite-group">
                    <img src="/assets/img/icons/euro.svg" alt="Icône euro">
                    <p>Coût : <?= htmlspecialchars(number_format($activite['coutUnitaire'], 2, ','))  ?> €</p>
                  </div>
                <?php endif; ?>

                <div class="activite-group">
                  <img src="/assets/img/icons/euro-outline.svg" alt="Icône euro">
                  <p>Prix : <?= htmlspecialchars( number_format($activite['prixUnitaire'], 2, ',')) ?> €</p>
                </div>
                <div class="activite-group">
                  <img src="/assets/img/icons/agenda.svg" alt="Icône agenda">
                  <p>Prochaine séance : <br> <?php if (!empty($activite['prochaine_seance_date'])): ?>
                      <?= htmlspecialchars(date('d/m/y H\hi', strtotime($activite['prochaine_seance_date'] . ' ' .  $activite['prochaine_seance_heure'])))  ?>
                    <?php endif; ?></p>
                </div>
                <div class="cta-group">
                  <a class="cta cta-secondary" href="/activites/show/<?= htmlspecialchars($activite['numActivite']) ?>">Voir les détails</a>
                </div>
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