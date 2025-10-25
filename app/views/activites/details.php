<main>

  <div class="container">
    <div class="activites-list row g-4">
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
      <!-- Div pour boostrap -->
      <div class="col-12 col-lg-6">

        <div class="cards-seances">
          <h2>Séances à venir</h2>
          <?php if (!empty($seancesAVenir)): ?>
            <!-- Séances à venir -->
            <ul class="card-seance">
              <?php foreach ($seancesAVenir as $seance): ?>
                <li>
                  <div class="seance-header">
                    <div class="left">
                      <img src="/assets/img/icons/triangle.svg" alt="">
                      <p>
                        <?= date('d/m/Y', strtotime($seance['date'])) ?> -
                        <?= $seance['heureDebut'] ?>
                      </p>
                    </div>
                    <div class="right">
                      <p><?= $seance['participants'] ?> participants</p>
                      <span><?= $seance['note'] ?></span>
                      <i class="fa-solid fa-star"></i>
                      <i class="fa-solid fa-trash"></i>
                    </div>
                  </div>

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
                </li>
              <?php endforeach; ?>
            </ul>
          <?php else: ?>
            <p>Aucune séance à venir pour le moment.</p>
          <?php endif; ?>

          <!-- Séances passéee -->
          <div class="card-seance">
            <h2>Séances passées</h2>
            <?php if (!empty($seancesPassees)): ?>
              <ul>
                <?php foreach ($seancesPassees as $seance): ?>
                  <li>
                    <div class="seance-header">
                      <div class="left">
                        <img src="/assets/img/icons/triangle.svg" alt="">
                        <p>
                          <?= date('d/m/Y', strtotime($seance['date'])) ?> -
                          <?= $seance['heureDebut'] ?>
                        </p>
                      </div>
                      <div class="right">
                        <p><?= $seance['participants'] ?> participants</p>
                        <span><?= $seance['note'] ?></span>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-trash"></i>
                      </div>
                    </div>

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
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php else: ?>
              <p>Aucune séance passées pour le moment.</p>
            <?php endif; ?>

          </div>
        </div>
      </div>

</main>