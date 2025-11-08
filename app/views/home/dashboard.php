<main>
  <div class="container">
    <h2>Bienvenue <?= htmlspecialchars($user['username']) ?> !</h2>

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
          <div class="card-header" >
            <h3 class="card-title text-center mb-3">Activités par jour</h3>
          </div>
          <div class="card-body" >
            <canvas id="chartNumberActivitesbyDay"></canvas>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-4">
        <div class="card h-100">
          <div class="card-header">
            <h3 class="card-title text-center mb-3">Participation par tanche d'age</h3>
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
          <table class="card-body">
            <tbody>
              <?php if (!empty($dashboardData['prochainesSeances'])): ?>
                <?php foreach ($dashboardData['prochainesSeances'] as $seance): ?>
                  <tr>
                    <td><?= htmlspecialchars(string: ucfirst($seance['nomActivite'])) ?></td>
                    <td><i class="<?= htmlspecialchars($seance['icone'] ?? 'fa-solid fa-circle-question') ?>"></i></td>
                    <td class="right">
                      <?= htmlspecialchars(date('d/m/y - H\hi', strtotime($seance['dateDebut'] . $seance['heureDebut']))) ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
                <?php else: ?>
                  <p>Pas de séances pour le moment</p>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</main>