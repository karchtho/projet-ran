<main>

  <div class="container">
    <?php if (!empty($adherents)): ?>
      <div class="row g-4 adherent-cards">
        <?php foreach ($adherents as $adherent): ?>
          <div class="col-12 col-md-6 col-lg-4 col-xl-3">
            <div class="adherent-card h-100" data-adherent-id="<?= htmlspecialchars($adherent['numAdherent']) ?>">
              <div class="adherent-header">
                <h3><span><?= htmlspecialchars($adherent['nom']) ?></span> <?= htmlspecialchars($adherent['prenom']) ?> </h3>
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
                    <p><?= $adherent['seances'] ?></p>
                  <?php else: ?>
                    <p>Aucune participation prévue à ce jour.</p>
                  <?php endif ?>
                </div>
                <div class="cta-group">
                  <button class="cta cta-outline-secondary"
                    type="button"
                    data-action="edit"
                    data-type="adherent"
                    data-adherent-id="<?= $adherent['numAdherent'] ?>"
                    data-adherent-nom="<?= htmlspecialchars($adherent['nom']) ?>"
                    data-adherent-prenom="<?= htmlspecialchars($adherent['prenom']) ?>"
                    data-adherent-adresse="<?= htmlspecialchars($adherent['adresse']) ?>"
                    data-adherent-ville="<?=htmlspecialchars($adherent['ville']) ?>"
                    data-adherent-code-postal="<?= htmlspecialchars($adherent['codePostal']) ?>"
                    data-adherent-date-naissance="<?= $adherent['dateNaissance'] ?>"
                    aria-label="Modifier">
                    <i class="fa-solid fa-pencil"></i>
                  </button>
                  <button class="cta cta-outline-danger"
                    type="button"
                    data-action="delete"
                    data-type="adherent"
                    data-adherent-id="<?= $adherent['numAdherent'] ?>"
                    data-adherent-nom="<?= htmlspecialchars($adherent['nom']) ?>"
                    data-adherent-prenom="<?= htmlspecialchars($adherent['prenom']) ?>"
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