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
              <p>Coût : <?= number_format($activite['coutUnitaire'], 2, ',') ?> €</p>
            </div>
            <div class="activite-group">
              <img src="/assets/img/icons/euro-outline.svg" alt="">
              <p>Prix : <?= number_format($activite['prixUnitaire'], 2, ',') ?> €</p>
            </div>
            <div class="activite-group">
              <img src="/assets/img/icons/agenda.svg" alt="">
              <p>Prochaine séance : <br> <?php if (!empty($activite['prochaine_seance_date'])): ?>
                  <?= date('d/m/Y H:i', strtotime($activite['prochaine_seance_date'] . ' ' .  $activite['prochaine_seance_heure'])) ?>
                <?php endif; ?></p>
            </div>
            <div class="cta-group">
              <button type="button"
                class="cta cta-secondary"
                type="button"
                data-action="edit"
                data-type="activite"
                data-num-activite="<?= $activite['numActivite'] ?>"
                data-nom-activite="<?= htmlspecialchars($activite['nomDisplay']) ?>"
                data-cout-unitaire="<?= $activite['coutUnitaire'] ?>"
                data-prix-unitaire="<?= $activite['prixUnitaire'] ?>"
                data-photo="<?= htmlspecialchars($activite['photo']) ?>"
                data-icone="<?= htmlspecialchars($activite['icone']) ?>"
                aria-label="Modifier l'activité">
                Modifier
              </button>
              <button type="button"
                class="cta cta-danger"
                data-action="delete"
                data-type="activite"
                data-num-activite="<?= $activite['numActivite'] ?>"
                data-nomActivite="<?= htmlspecialchars($activite['nomDisplay']) ?>"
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
                      <?= date('d/m/Y', strtotime($seance['dateDebut'])) ?> -
                      <?= $seance['heureDebut'] ?>
                    </p>
                  </div>
                  <div class="right">
                    <p class="caption"><?= $seance['nbParticipants'] ?> pax</p>
                    <p>
                      n/a
                      <i class="fa-solid fa-star"></i>
                    </p>
                    <button type="button"
                      class="cta cta-danger"
                      data-action="delete"
                      data-type="seance"
                      data-num-seance="<?= $seance['numSeance'] ?>"
                      data-dateDebut="<?= $seance['dateDebut'] ?>"
                      data-num-activite="<?= $activite['numActivite'] ?>"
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
                              data-num-adherent="<?= $participant['numAdherent'] ?>"
                              data-participant-nom="<?= htmlspecialchars($participant['nom'] . ' ' . $participant['prenom']) ?>"
                              data-num-seance="<?= $seance['numSeance'] ?>"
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
                          data-num-seance="<?= $seance['numSeance'] ?>">
                          Ajouter un adhérent <i class="fa-solid fa-plus"></i>
                        </button>
                      </div>
                    </ul>
                  <?php else: ?>
                    <p>Aucun participant à cette séance</p>
                    <button type="button"
                          class="cta cta-primary"
                          data-action="add"
                          data-type="participant"
                          data-num-seance="<?= $seance['numSeance'] ?>">
                          Ajouter un adhérent <i class="fa-solid fa-plus"></i>
                        </button>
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
                      <?= date('d/m/Y', strtotime($seance['dateDebut'])) ?> -
                      <?= $seance['heureDebut'] ?>
                    </p>
                  </div>
                  <div class="right">
                    <p class="caption"><?= $seance['nbParticipants'] ?> pax</p>
                    <p>
                      <?= $seance['moyenne_notes'] ?>
                      <i class="fa-solid fa-star"></i>
                    </p>
                    <button type="button"
                      class="cta cta-danger"
                      data-action="delete"
                      data-type="seance"
                      data-num-seance="<?= $seance['numSeance'] ?>"
                      data-dateDebut="<?= $seance['dateDebut'] ?>"
                      data-num-activite="<?= $activite['numActivite'] ?>"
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
                              data-num-adherent="<?= $participant['numAdherent'] ?>"
                              data-num-seance="<?= $seance['numSeance'] ?>"
                              data-participant-nom="<?= htmlspecialchars($participant['nom'] . ' ' . $participant['prenom']) ?>">
                              <?php for ($i = 1; $i <= 5; $i++): ?>
                                <?php $isFilled = $i <= $participant['noteAppreciation']; ?>
                                <button type="button"
                                  class="star-button"
                                  data-action="rate"
                                  data-type="seance"
                                  data-rating="<?= $i ?>"
                                  data-num-adherent="<?= $participant['numAdherent'] ?>"
                                  data-num-seance="<?= $seance['numSeance'] ?>"
                                  data-participant-nom="<?= htmlspecialchars($participant['nom'] . ' ' . $participant['prenom']) ?>">
                                  <i class="fa-<?= $isFilled ? 'solid' : 'regular' ?> fa-star star" data-value="<?= $i ?>"></i>
                                </button>
                              <?php endfor; ?>
                            </div>
                          <?php else: ?>
                            <div class="rating rating-interactive rating-empty"
                              data-rating="0"
                              data-num-adherent="<?= $participant['numAdherent'] ?>"
                              data-num-seance="<?= $seance['numSeance'] ?>"
                              data-participant-nom="<?= htmlspecialchars($participant['nom'] . ' ' . $participant['prenom']) ?>">
                              <?php for ($i = 1; $i <= 5; $i++): ?>
                                <button type="button"
                                  class="star-button"
                                  data-action="rate"
                                  data-type="seance"
                                  data-rating="<?= $i ?>"
                                  data-num-adherent="<?= $participant['numAdherent'] ?>"
                                  data-num-seance="<?= $seance['numSeance'] ?>"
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