<main>
  <div class="container">
    <h1 class="mb-4">Bienvenue <?= htmlspecialchars($user['username']) ?> !</h1>

    <!-- Première rangée : 2 cartes statistiques -->
    <div class="row g-4 mb-4">
      <div class="col-12 col-md-6">
        <div class="card h-100 shadow-sm">
          <div class="card-body text-center">
            <h3 class="card-title">Activités</h3>
            <p class="display-4 fw-bold text-primary"><?= $dashboardData['activitesCount'] ?></p>
            <a href="/activites" class="btn btn-primary mt-3">Voir les activités</a>
          </div>
        </div>
      </div>

      <div class="col-12 col-md-6">
        <div class="card h-100 shadow-sm">
          <div class="card-body text-center">
            <h3 class="card-title">Adhérents</h3>
            <p class="display-4 fw-bold text-success"><?= $dashboardData['adherentsCount'] ?></p>
            <a href="/adherents" class="btn btn-success mt-3">Voir les adhérents</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Deuxième rangée : 3 cartes avec graphiques -->
    <div class="row g-4 mb-4">
      <div class="col-12 col-lg-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h5 class="card-title text-center mb-3">Répartition des activités</h5>
            <canvas id="chartActivites"></canvas>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h5 class="card-title text-center mb-3">Participation mensuelle</h5>
            <canvas id="chartParticipations"></canvas>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h5 class="card-title text-center mb-3">Évolution des adhérents</h5>
            <canvas id="chartAdherents"></canvas>
          </div>
        </div>
      </div>
    </div>

    <!-- Troisième rangée : 2 graphiques supplémentaires -->
    <div class="row g-4 mb-4">
      <div class="col-12 col-md-6">
        <div class="card shadow-sm">
          <div class="card-body">
            <h5 class="card-title text-center mb-3">Taux de présence</h5>
            <canvas id="chartPresence"></canvas>
          </div>
        </div>
      </div>

      <div class="col-12 col-md-6">
        <div class="card shadow-sm">
          <div class="card-body">
            <h5 class="card-title text-center mb-3">Activités populaires</h5>
            <canvas id="chartPopularite"></canvas>
          </div>
        </div>
      </div>
    </div>

    <!-- Prochaines séances -->
    <?php if (!empty($prochaines_seances)): ?>
      <div class="row">
        <div class="col-12">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="card-title">Prochaines séances</h5>
              <ul class="list-group list-group-flush">
                <?php foreach ($prochaines_seances as $seance): ?>
                  <li class="list-group-item">
                    <strong><?= htmlspecialchars($seance['nom']) ?></strong> - <?= $seance['date'] ?>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</main>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('chartPopularite');

    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
        datasets: [{
          label: '# of Votes',
          data: [12, 19, 3, 5, 2, 3],
          borderWidth: 1
        }]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });
  })
</script>