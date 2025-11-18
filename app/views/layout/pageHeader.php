<div id="page-header">
  <h1><?= htmlspecialchars($h1 ?? $activite['nomDisplay'] ?? $adherent['nom'] ?? 'Page') ?></h1>
  <div class="search-add">
    <?php if (isset($searchConfig)): ?>
      <form action="<?= $searchConfig['action'] ?>" method="GET" class="search-form">
        <div class="form-group">
          <label for="search">Recherche <?= $searchConfig['type'] ?></label>
          <select name="<?= $searchConfig['id'] ?>_id" id='search' <?= $searchConfig['data-type'] === 'activite' ? 'onchange="this.form.submit()"' : '' ?>>
            <option value=""><?= $searchConfig['option'] ?></option>
            <?php foreach ($selectOptions ?? [] as $option): ?>
              <?php
              // Déterminer la bonne clé selon le type de donnée
              $optionId = $searchConfig['data-type'] === 'adherent' ? $option['numAdherent'] : $option['numActivite'];
              ?>
              <option value="<?= $optionId ?>"
                <?= ($filtreActif == $optionId) ? 'selected' : '' ?>>
                <?= htmlspecialchars($option['nomDisplay'] ?? strtoupper($option['nom']) . ' '. $option['prenom']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </form>
      
      <?php if ($user['role'] === 'admin'):?>
      <button type="button"
        class="cta cta-outline-secondary"
        data-action="add"
        data-num-activite="<?= htmlspecialchars($filtreActif ?? $activite['numActivite'] ?? '') ?>"
        data-nom-activite="<?= htmlspecialchars($activite['nomActivite'] ?? '') ?>"
        data-type="<?=  $searchConfig['button-type'] ?? $searchConfig['data-type'] ?>"
        aria-label="Ajouter <?= $searchConfig['add'] ?>">
        Ajouter <?= $searchConfig['add'] ?> <i class="fa-solid fa-plus"></i>
      </button>
    <?php endif; ?>

    <?php endif; ?>
  </div>
  <div class="user">
    <img src="<?= $user['photo'] ?>" alt="Photo de profil de l'utilisateur actuel : <?= htmlspecialchars($user['prenom']) ?>">
    <div class="user-info">
      <p><?= !empty($user['nom']) ? htmlspecialchars($user['nom'] . ' ' . $user['prenom']) : htmlspecialchars($user['username']) ?> </p>
      <p class="caption"><?= htmlspecialchars($user['role']) ?></p>
    </div>


  </div>
</div>
<hr id="page-header-separator">