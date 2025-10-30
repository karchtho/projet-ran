<div id="page-header">
  <h1><?= htmlspecialchars($h1 ?? $activite['nom_display'] ?? $adherent['nom'] ?? 'Page') ?></h1>
  <div class="search-add">
    <?php if (isset($searchConfig)): ?>
      <form action="<?= $searchConfig['action'] ?>" method="GET" class="search-form">
        <div class="form-group">
          <label for="search">Recherche <?= $searchConfig['type'] ?></label>
          <select name="<?= $searchConfig['id'] ?>_id" id=search onchange="this.form.submit()">
            <option value=""><?= $searchConfig['option'] ?></option>
            <?php foreach ($selectOptions ?? [] as $option): ?>
              <option value="<?= $option['id'] ?>"
                <?= ($filtreActif == $option['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($option['nom_display'] ?? $option['prenom'] . ' ' . $option['nom']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </form>
      <button type="button"
        class="cta cta-outline-secondary"
        data-action="add"
        data-type="<?= $searchConfig['data-type'] ?>"
        aria-label="Ajouter <?= $searchConfig['add'] ?>">
        Ajouter <?= $searchConfig['add'] ?> <i class="fa-solid fa-plus"></i>
      </button>
    <?php endif; ?>
  </div>
  <div class="user">
    <img src="<?= $user['photo'] ?>" alt="Photo de l'utilisateur actuel">
    <div class="user-info">
      <p><?= htmlspecialchars($user['username']) ?> </p>
      <p class="caption"><?= htmlspecialchars($user['role']) ?></p>
    </div>


  </div>
</div>
<hr id="page-header-separator">