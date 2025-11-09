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
            <?php if ($user['role'] === 'admin'): ?>

              <div class="activite-group">
                <img src="/assets/img/icons/euro.svg" alt="">
                <p>Coût : <?= htmlspecialchars(number_format($activite['coutUnitaire'], 2, ',')) ?> €</p>
              </div>
            <?php endif; ?>
            <div class="activite-group">
              <img src="/assets/img/icons/euro-outline.svg" alt="">
              <p>Prix : <?= htmlspecialchars(number_format($activite['prixUnitaire'], 2, ','))  ?> €</p>
            </div>
            <div class="activite-group">
              <img src="/assets/img/icons/agenda.svg" alt="">
              <p>Prochaine séance : <br> <?php if (!empty($activite['prochaine_seance_date'])): ?>
                  <?= htmlspecialchars(date('d/m/y - H\hi', strtotime($activite['prochaine_seance_date'] .  $activite['prochaine_seance_heure']))) ?>
                <?php endif; ?></p>
            </div>

            <?php if ($user['role'] === 'admin'): ?>
              <div class="cta-group">
                <button type="button"
                  class="cta cta-secondary"
                  type="button"
                  data-action="edit"
                  data-type="activite"
                  data-num-activite="<?= htmlspecialchars($activite['numActivite'])  ?>"
                  data-nom-activite="<?= htmlspecialchars($activite['nomActivite']) ?>"
                  data-cout-unitaire="<?= htmlspecialchars($activite['coutUnitaire'])  ?>"
                  data-prix-unitaire="<?= htmlspecialchars($activite['prixUnitaire']) ?>"
                  data-photo="<?= htmlspecialchars($activite['photo']) ?>"
                  data-icone="<?= htmlspecialchars($activite['icone']) ?>"
                  aria-label="Modifier l'activité">
                  Modifier
                </button>
                <button type="button"
                  class="cta cta-danger"
                  data-action="delete"
                  data-type="activite"
                  data-num-activite="<?= htmlspecialchars($activite['numActivite']) ?>"
                  data-nom-activite="<?= htmlspecialchars($activite['nomDisplay']) ?>"
                  aria-label="Supprimer l'activité">
                  Supprimer
                </button>
              </div>
            <?php endif; ?>

          </div>
        </div>
      </div>

      <!-- Div pour boostrap -->
      <div class="col-12 col-lg-6">
        <!-- Séances à venir -->

        <details class="cards-seances">
          <summary class="card-seances-header">
            <img src="/assets/img/icons/triangle.svg" class="arrow" alt="">
            <h2>Séances à venir</h2>
          </summary>
          <?php if (!empty($seancesAVenir)): ?>
            <?php foreach ($seancesAVenir as $seance): ?>
              <details class="card-seance">
                <summary class="seance-header">
                  <div class="left">
                    <img src="/assets/img/icons/triangle.svg" class="arrow" alt="">
                    <p>
                      <?= htmlspecialchars(string: date('d/m/y - H\hi', strtotime($seance['dateDebut'] . $seance['heureDebut'])))  ?>
                    </p>
                  </div>
                  <div class="right">
                    <p class="caption"><?= htmlspecialchars($seance['nbParticipants'])  ?> pax</p>
                    <p>
                      n/a
                      <i class="fa-regular fa-star"></i>
                    </p>

                    <?php if ($user['role'] === 'admin'): ?>

                      <button type="button"
                        class="cta cta-danger"
                        data-action="delete"
                        data-type="seance"
                        data-num-seance="<?= htmlspecialchars($seance['numSeance'])  ?>"
                        data-dateDebut="<?= htmlspecialchars($seance['dateDebut']) ?>"
                        data-num-activite="<?= htmlspecialchars($activite['numActivite']) ?>"
                        aria-label="Supprimer la séance">
                        <i class="fa-solid fa-trash"></i>
                      </button>
                    <?php endif ?>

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
                          <p><?= htmlspecialchars(strtoupper(strtoupper($participant['nom'])) . ' ' . ucfirst($participant['prenom'])) ?></p>
                          <div class="utils">
                            <div class="rating rating-empty">
                              <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fa-regular fa-star star"></i>
                              <?php endfor; ?>
                            </div>

                            <?php if ($user['role'] === 'admin'): ?>
                              <button type="button"
                                class="cta cta-outline-danger"
                                data-action="delete"
                                data-type="participant"
                                data-num-adherent="<?= htmlspecialchars($participant['numAdherent'])  ?>"
                                data-participant-nom="<?= htmlspecialchars($participant['nom'] . ' ' . $participant['prenom']) ?>"
                                data-num-seance="<?= htmlspecialchars($seance['numSeance']) ?>"
                                aria-label="Retirer le participant">
                                <i class="fa-solid fa-trash"></i>
                              </button>
                            <?php endif; ?>

                          </div>
                        </li>
                      <?php endforeach; ?>
                    </ul>
                    <div class="cta-group">
                      <button type="button"
                        class="cta cta-primary"
                        data-action="add"
                        data-type="participant"
                        data-num-seance="<?= htmlspecialchars($seance['numSeance']) ?>">
                        <?= ($user['role'] === 'admin') ? 'Ajouter un(e) adhérent(e)' : 'S\'inscrire à la séance' ?>
                        <i class="fa-solid fa-plus"></i>
                      </button>
                    </div>
                  <?php else: ?>
                    <p>Aucun participant à cette séance</p>
                    <div class="cta-group">
                      <button type="button"
                        class="cta cta-primary"
                        data-action="add"
                        data-type="participant"
                        data-num-seance="<?= htmlspecialchars($seance['numSeance']) ?>">
                        <?= ($user['role'] === 'admin') ? 'Ajouter un(e) adhérent(e)' : 'S\'inscrire àa la séance' ?>
                        <i class="fa-solid fa-plus"></i>

                      </button>
                    </div>
                  <?php endif; ?>
                </div>
              </details>
            <?php endforeach; ?>

          <?php else: ?>
            <p>Aucune séance à venir pour le moment.</p>
          <?php endif; ?>

        </details>

        <!-- Séances passéee -->
        <details class="cards-seances">
          <summary class="card-seances-header">
            <img src="/assets/img/icons/triangle.svg" class="arrow" alt="">
            <h2>Séances Passées</h2>
          </summary>
          <?php if (!empty($seancesPassees)): ?>

            <?php foreach ($seancesPassees as $seance): ?>
              <details class="card-seance">
                <summary class="seance-header">
                  <div class="left">
                    <img src="/assets/img/icons/triangle.svg" class="arrow" alt="">
                    <p>
                      <?= htmlspecialchars(date('d/m/Y - H\hi', strtotime($seance['dateDebut'] . $seance['heureDebut']))) ?>
                    </p>
                  </div>
                  <div class="right">
                    <p class="caption"><?= htmlspecialchars($seance['nbParticipants']) ?> pax</p>
                    <p>
                      <?= htmlspecialchars($seance['moyenne_notes'] ?? ' ')  ?>
                      <i class="fa-solid fa-star"></i>
                    </p>

                    <?php if ($user['role'] === 'admin'): ?>

                      <button type="button"
                        class="cta cta-danger"
                        data-action="delete"
                        data-type="seance"
                        data-num-seance="<?= htmlspecialchars($seance['numSeance'])  ?>"
                        data-dateDebut="<?= htmlspecialchars($seance['dateDebut']) ?>"
                        data-num-activite="<?= htmlspecialchars($activite['numActivite']) ?>"
                        aria-label="Supprimer la séance">
                        <i class="fa-solid fa-trash"></i>
                      </button>
                    <?php endif; ?>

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
                          <p><?= htmlspecialchars(strtoupper($participant['nom']) . ' ' . $participant['prenom']) ?></p>

                          <?php if ($user['role'] === 'admin' || $user['numAdherent'] === $participant['numAdherent']): ?>

                            <?php if ($participant['noteAppreciation'] !== null): ?>

                              <div class="rating rating-interactive"
                                data-rating="<?= htmlspecialchars($participant['noteAppreciation'])  ?>"
                                data-num-adherent="<?= htmlspecialchars($participant['numAdherent']) ?>"
                                data-num-seance="<?= htmlspecialchars($seance['numSeance']) ?>"
                                data-participant-nom="<?= htmlspecialchars($participant['nom'] . ' ' . $participant['prenom']) ?>">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                  <?php $isFilled = $i <= htmlspecialchars($participant['noteAppreciation']); ?>
                                  <button type="button"
                                    class="star-button"
                                    data-action="rate"
                                    data-type="seance"
                                    data-rating="<?= $i ?>"
                                    data-num-adherent="<?= htmlspecialchars($participant['numAdherent'])  ?>"
                                    data-num-seance="<?= htmlspecialchars($seance['numSeance']) ?>"
                                    data-participant-nom="<?= htmlspecialchars($participant['nom'] . ' ' . $participant['prenom']) ?>">
                                    <i class="fa-<?= $isFilled ? 'solid' : 'regular' ?> fa-star star" data-value="<?= $i ?>"></i>
                                  </button>
                                <?php endfor; ?>
                              </div>
                            <?php else: ?>

                              <div class="rating rating-interactive rating-empty"
                                data-rating="0"
                                data-num-adherent="<?= htmlspecialchars($participant['numAdherent']) ?>"
                                data-num-seance="<?= htmlspecialchars($seance['numSeance']) ?>"
                                data-participant-nom="<?= htmlspecialchars($participant['nom'] . ' ' . $participant['prenom']) ?>">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                  <button type="button"
                                    class="star-button"
                                    data-action="rate"
                                    data-type="seance"
                                    data-rating="<?= $i ?>"
                                    data-num-adherent="<?= htmlspecialchars($participant['numAdherent']) ?>"
                                    data-num-seance="<?= htmlspecialchars($seance['numSeance']) ?>"
                                    data-participant-nom="<?= htmlspecialchars($participant['nom'] . ' ' . $participant['prenom']) ?>">
                                    <i class="fa-regular fa-star star" data-value="<?= $i ?>"></i>
                                  </button>
                                <?php endfor; ?>
                              </div>
                            <?php endif; ?>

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

        </details>
      </div>





</main>