<main>

  <div class="container">
    <div class="activites-list row g-4">
      <div class="col-12 col-lg-6">
        <div class="activite-card">
          <div class="activite-header">
            <h2><?= htmlspecialchars($activite['nomDisplay']) ?></h2>
            <i class="<?= htmlspecialchars($activite['icone'] ?? 'fa-solid fa-circle-question') ?>"></i>
          </div>
          <div class="activite-card-body <?= htmlspecialchars($activite['nomActivite']) ?>" style="--bg-image:url(<?= htmlspecialchars($activite['photo'] ?? '/assets/img/photos/activite-placehholder.png') ?>);background-position:center;">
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
              <button type="button"
                class="cta cta-secondary"
                type="button"
                data-action="edit"
                data-type="activite"
                data-activite-id="<?= $activite['numActivite'] ?>"
                data-activite-nom="<?= htmlspecialchars($activite['nomDisplay']) ?>"
                data-activite-cout-unitaire="<?= number_format($activite['coutUnitaire'], 2) ?>"
                data-activite-prix-unitaire="<?= number_format($activite['prixUnitaire'], 2) ?>"
                data-activite-photo="<?= htmlspecialchars($activite['photo']) ?>"
                data-activite-icone="<?= htmlspecialchars($activite['icone']) ?>"
                aria-label="Modifier l'activité">
                Modifier
              </button>
              <button type="button"
                class="cta cta-danger"
                data-action="delete"
                data-type="activite"
                data-activite-id="<?= $activite['numActivite'] ?>"
                data-activite-nom="<?= htmlspecialchars($activite['nomDisplay']) ?>"
                aria-label="Supprimer l'activité">
                Supprimer
              </button>
            </div>
          </div>
        </div>
      </div>
      <!-- Div pour boostrap -->
      <div class="col-12 col-lg-6">
        <!-- Séances à venir -->
        <div class="cards-seances">
          <h2>Séances à venir</h2>
          <?php if (!empty($seancesAVenir)): ?>

            <?php foreach ($seancesAVenir as $seance): ?>
              <details class="card-seance">
                <summary class="seance-header">
                  <div class="left">
                    <img src="/assets/img/icons/triangle.svg" class="arrow" alt="">
                    <p>
                      <?= date('d/m/Y', strtotime($seance['date'])) ?> -
                      <?= $seance['heureDebut'] ?>
                    </p>
                  </div>
                  <div class="right">
                    <p class="caption"><?= $seance['participants'] ?> pax</p>
                    <p>
                      <?= $seance['note'] ?>
                      <i class="fa-solid fa-star"></i>
                    </p>
                    <button type="button"
                      class="cta cta-danger"
                      data-action="delete"
                      data-type="seance"
                      data-seance-id="<?= $seance['id'] ?>"
                      data-seance-date="<?= $seance['date'] ?>"
                      data-activite-id="<?= $activite['numActivite'] ?>"
                      aria-label="Supprimer la séance">
                      <i class="fa-solid fa-trash"></i>
                    </button>
                  </div>
                </summary>

                <div class="seance-body">
                  <hr>
                  <h3>Liste des participants</h3>
                  <hr>
                  <?php if (!empty($seance['listeParticipants'])): ?>
                    <ul>
                      <?php foreach ($seance['listeParticipants'] as $participant): ?>
                        <li>
                          <p><?= htmlspecialchars($participant['nom'] . ' ' . $participant['prenom']) ?></p>

                          <div class="utils">
                            <div class="rating rating-empty">
                              <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fa-regular fa-star star"></i>
                              <?php endfor; ?>
                            </div>

                            <button type="button"
                              class="cta cta-outline-danger"
                              data-action="delete"
                              data-type="participant"
                              data-participant-id="<?= $participant['numAdherent'] ?>"
                              data-participant-nom="<?= htmlspecialchars($participant['nom'] . ' ' . $participant['prenom']) ?>"
                              data-seance-id="<?= $seance['id'] ?>"
                              aria-label="Retirer le participant">
                              <i class="fa-solid fa-trash"></i>
                            </button>
                          </div>
                        </li>
                      <?php endforeach; ?>
                      <div class="cta-group">
                        <button type="button"
                          class="cta cta-primary"
                          data-action="add"
                          data-type="participant"
                          data-seance-id="<?= $seance['id'] ?>">
                          Ajouter un adhérent <i class="fa-solid fa-plus"></i>
                        </button>
                      </div>
                    </ul>
                  <?php else: ?>
                    <p>Aucun participant à cette séance</p>
                  <?php endif; ?>
                </div>
              </details>
            <?php endforeach; ?>

          <?php else: ?>
            <p>Aucune séance à venir pour le moment.</p>
          <?php endif; ?>
        </div>

        <!-- Séances passéee -->
        <div class="cards-seances">
          <h2>Séances passées</h2>
          <?php if (!empty($seancesPassees)): ?>

            <?php foreach ($seancesPassees as $seance): ?>
              <details class="card-seance">
                <summary class="seance-header">
                  <div class="left">
                    <img src="/assets/img/icons/triangle.svg" class="arrow" alt="">
                    <p>
                      <?= date('d/m/Y', strtotime($seance['date'])) ?> -
                      <?= $seance['heureDebut'] ?>
                    </p>
                  </div>
                  <div class="right">
                    <p class="caption"><?= $seance['participants'] ?> pax</p>
                    <p>
                      <?= $seance['note'] ?>
                      <i class="fa-solid fa-star"></i>
                    </p>
                    <button type="button"
                      class="cta cta-danger"
                      data-action="delete"
                      data-type="seance"
                      data-seance-id="<?= $seance['id'] ?>"
                      data-seance-date="<?= $seance['date'] ?>"
                      data-activite-id="<?= $activite['numActivite'] ?>"
                      aria-label="Supprimer la séance">
                      <i class="fa-solid fa-trash"></i>
                    </button>
                  </div>
                </summary>

                <div class="seance-body">
                  <hr>
                  <h3>Liste des participants</h3>
                  <hr>
                  <?php if (!empty($seance['listeParticipants'])): ?>
                    <ul>
                      <?php foreach ($seance['listeParticipants'] as $participant): ?>
                        <li>
                          <p><?= htmlspecialchars($participant['nom'] . ' ' . $participant['prenom']) ?></p>
                          <?php if ($participant['noteAppreciation'] !== null): ?>
                            <div class="rating rating-interactive"

                              data-rating="<?= $participant['noteAppreciation'] ?>"
                              data-adherent-id="<?= $participant['numAdherent'] ?>"
                              data-seance-id="<?= $seance['id'] ?>"
                              data-participant-nom="<?= htmlspecialchars($participant['nom'] . ' ' . $participant['prenom']) ?>">
                              <?php for ($i = 1; $i <= 5; $i++): ?>
                                <?php $isFilled = $i <= $participant['noteAppreciation']; ?>
                                <button type="button"
                                  class="star-button"
                                  data-action="rate"
                                  data-type="seance"
                                  data-rating="<?= $i ?>"
                                  data-adherent-id="<?= $participant['numAdherent'] ?>"
                                  data-seance-id="<?= $seance['id'] ?>"
                                  data-participant-nom="<?= htmlspecialchars($participant['nom'] . ' ' . $participant['prenom']) ?>">
                                  <i class="fa-<?= $isFilled ? 'solid' : 'regular' ?> fa-star star" data-value="<?= $i ?>"></i>
                                </button>
                              <?php endfor; ?>
                            </div>
                          <?php else: ?>
                            <div class="rating rating-interactive rating-empty"
                              data-rating="0"
                              data-adherent-id="<?= $participant['numAdherent'] ?>"
                              data-seance-id="<?= $seance['id'] ?>"
                              data-participant-nom="<?= htmlspecialchars($participant['nom'] . ' ' . $participant['prenom']) ?>">
                              <?php for ($i = 1; $i <= 5; $i++): ?>
                                <button type="button"
                                  class="star-button"
                                  data-action="rate"
                                  data-type="seance"
                                  data-rating="<?= $i ?>"
                                  data-adherent-id="<?= $participant['numAdherent'] ?>"
                                  data-seance-id="<?= $seance['id'] ?>"
                                  data-participant-nom="<?= htmlspecialchars($participant['nom'] . ' ' . $participant['prenom']) ?>">
                                  <i class="fa-regular fa-star star" data-value="<?= $i ?>"></i>
                                </button>
                              <?php endfor; ?>
                            </div>
                          <?php endif; ?>
                        </li>
                      <?php endforeach; ?>
                    </ul>
                  <?php else: ?>
                    <p>Aucun participant à cette séance</p>
                  <?php endif; ?>
                </div>
              </details>
            <?php endforeach; ?>

          <?php else: ?>
            <p>Aucune séance passées pour le moment.</p>
          <?php endif; ?>

        </div>
      </div>

</main>