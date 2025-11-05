<main>

  <div class="container">
    <?php if (!empty($adherents)): ?>
      <div class="row g-4 adherent-cards">
        <?php foreach ($adherents as $adherent): ?>
          <div class="col-12 col-md-6 col-lg-4 col-xl-3">
            <div class="adherent-card h-100" data-num-adherent="<?= htmlspecialchars($adherent['numAdherent']) ?>">
              <div class="adherent-header">
                <h3><span><?= htmlspecialchars(strtoupper($adherent['nom'])) ?></span> <?= htmlspecialchars($adherent['prenom']) ?> </h3>
              </div>
              <div class="adherent-body">
                <div class="adherent-group">
                  <p class="caption">Âge :</p>
                  <p><?= htmlspecialchars($adherent['age']) . ' ans' ?></p>
                </div>
                <div class="adherent-group">
                  <p class="caption">Adresse :</p>
                  <p><?= htmlspecialchars($adherent['adresse'])  ?>,</p>
                  <p><?= htmlspecialchars($adherent['codePostal']) ?>,</p>
                  <p><?= htmlspecialchars($adherent['ville']) ?>.</p>
                </div>
                <div class="adherent-group">
                  <p class="caption">Séances à venir :</p>
                  <?php if ($adherent['seances'] > 0): ?>
                    <p><?= htmlspecialchars($adherent['seances'] )?></p>
                  <?php else: ?>
                    <p>Aucune participation prévue à ce jour.</p>
                  <?php endif ?>
                </div>
                <div class="cta-group">
                  <button class="cta cta-outline-secondary"
                    type="button"
                    data-action="edit"
                    data-type="adherent"
                    data-num-adherent="<?= htmlspecialchars($adherent['numAdherent'] )?>"
                    data-nom="<?= htmlspecialchars($adherent['nom']) ?>"
                    data-prenom="<?= htmlspecialchars($adherent['prenom']) ?>"
                    data-adresse="<?= htmlspecialchars($adherent['adresse']) ?>"
                    data-ville="<?=htmlspecialchars($adherent['ville']) ?>"
                    data-code-postal="<?= htmlspecialchars($adherent['codePostal']) ?>"
                    data-date-naissance="<?= htmlspecialchars($adherent['dateNaissance']) ?>"
                    aria-label="Modifier">
                    <i class="fa-solid fa-pencil"></i>
                  </button>
                  <button class="cta cta-outline-danger"
                    type="button"
                    data-action="delete"
                    data-type="adherent"
                    data-num-adherent="<?= htmlspecialchars($adherent['numAdherent'] ) ?>"
                    data-nom="<?= htmlspecialchars($adherent['nom']) ?>"
                    data-prenom="<?= htmlspecialchars($adherent['prenom']) ?>"
                    aria-label="Supprimer">
                    <i class="fa-solid fa-trash"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

    <?php else: ?>
      <div>
        <p>Aucun adherent pour le moment.</p>
      </div>
    <?php endif; ?>
  </div>

</main>