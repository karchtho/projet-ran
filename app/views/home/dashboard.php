<main>
  <div class="container">
    <h2>Bienvenue <?= htmlspecialchars($user['prenom']) ?> !</h2>

    <!-- Première rangée : 2 cartes statistiques -->
    <div class="row g-5 mb-5">
      <div class="col-12 col-md-6">
        <div class="card h-100">
          <div class="card-header">
            <h3 class="card-title">Notes récentes <span class="caption">(30 derniers jours)</span></h3>
          </div>
          <div class="card-body">
            <canvas id="chartRecentRating"></canvas>
          </div>
        </div>
      </div>

      <div class="col-12 col-md-6">
        <div class="card h-100">
          <div class="card-header">
            <h3 class="card-title">Adhérents par activités <span class="caption">(30 derniers jours)</span> </h3>
          </div>
          <div class="card-body">
            <canvas id="chartRecentActiviteByAdherents"></canvas>
          </div>
        </div>
      </div>
    </div>

    <!-- Deuxième rangée : 3 cartes avec graphiques -->
    <div class="row g-5 mb-5">
      <div class="col-12 col-lg-4">
        <div class="card h-100">
          <div class="card-header">
            <h3 class="card-title text-center mb-3">Activités par jour</h3>
          </div>
          <div class="card-body">
            <canvas id="chartNumberActivitesbyDay"></canvas>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-4">
        <div class="card h-100">
          <div class="card-header">
            <h3 class="card-title text-center mb-3">Participation par tranche d'age</h3>
          </div>
          <div class="card-body">
            <canvas id="chartParticipationsByAge"></canvas>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-4">
        <div class="card h-100">
          <div class="card-header">
            <h3 class="card-title">Prochaines séances</h3>
          </div>
          <div class="card-body">
            <ul>
              <?php if (!empty($dashboardData['prochainesSeances'])): ?>
                <?php foreach ($dashboardData['prochainesSeances'] as $seance): ?>
                  <li>
                    <span><?= htmlspecialchars(string: ucfirst($seance['nomActivite'])) ?></span>
                    <span><i class="<?= htmlspecialchars($seance['icone'] ?? 'fa-solid fa-circle-question') ?>"></i></span>
                    <span class="right">
                      <?= htmlspecialchars(date('d/m/y - H\hi', strtotime($seance['dateDebut'] . $seance['heureDebut']))) ?>
                    </span>
                  </li>
                <?php endforeach; ?>
              <?php else: ?>
                <p>Pas de séances pour le moment</p>
              <?php endif; ?>
            </ul>
          </div>
        </div>
      </div>

    </div>
  </div>
</main>