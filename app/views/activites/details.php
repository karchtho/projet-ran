<main>

  <div class="container">
    <div class="activites-list row g-4">
      <div class="col-12 col-lg-6">
        <div class="activite-card">
          <div class="activite-header">
            <h2><?= htmlspecialchars($activite['nom_display']) ?></h2>
            <?= $activite['icone'] ?>
          </div>
          <div class="activite-card-body <?= htmlspecialchars($activite['nom_css']) ?>">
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
                data-action="edit"
                data-type="activite"
                data-activite-id="<?= $activite['id'] ?>"
                data-activite-nom="<?= htmlspecialchars($activite['nom_display']) ?>"
                aria-label="Modifier l'activité">
                Modifier
              </button>
              <button type="button"
                class="cta cta-danger"
                data-action="delete"
                data-type="activite"
                data-activite-id="<?= $activite['id'] ?>"
                data-activite-nom="<?= htmlspecialchars($activite['nom_display']) ?>"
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
                      <p><?= $seance['participants'] ?> pax</p>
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
                        data-activite-id="<?= $activite['id'] ?>"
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

                              <div class="rating" data-rating="<?= $participant['noteAppreciation'] ?>">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                  <?php $isFilled = $i <= $participant['noteAppreciation']; ?>
                                  <i class="fa-<?= $isFilled ? 'solid' : 'regular' ?> fa-star star" data-value="<?= $i ?>"></i>
                                <?php endfor; ?>
                              </div>

                            <?php else: ?>
                              <div class="utils">
                                <div class="rating rating-empty" data-participant-id="<?= $participant['numAdherent'] ?>" data-seance-id="<?= $seance['id'] ?>">
                                  <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fa-regular fa-star star" data-value="<?= $i ?>"></i>
                                  <?php endfor; ?>
                                </div>

                              <?php endif; ?>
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
                      <p><?= $seance['participants'] ?> pax</p>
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
                        data-activite-id="<?= $activite['id'] ?>"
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
                              <div class="rating" data-rating="<?= $participant['noteAppreciation'] ?>">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                  <?php $isFilled = $i <= $participant['noteAppreciation']; ?>
                                  <i class="fa-<?= $isFilled ? 'solid' : 'regular' ?> fa-star star" data-value="<?= $i ?>"></i>
                                <?php endfor; ?>
                              </div>
                            <?php else: ?>
                              <div class="rating rating-empty" data-participant-id="<?= $participant['numAdherent'] ?>" data-seance-id="<?= $seance['id'] ?>">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                  <i class="fa-regular fa-star star" data-value="<?= $i ?>"></i>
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