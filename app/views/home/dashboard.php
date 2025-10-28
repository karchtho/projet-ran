<main>
    <div class="dashboard">

        <p>Bienvenue <?= htmlspecialchars($user['username']) ?> !</p>

        <div class="dashboard-stats">
            <div class="stat-card">
                <h3>Activités</h3>
                <p class="stat-number"><?= $dashboardData['activitesCount']?></p>
                <a href="/activites" class="cta cta-primary">Voir les activités</a>
            </div>

            <div class="stat-card">
                <h3>Adhérents</h3>
                <p class="stat-number"><?= $dashboardData['adherentsCount']?></p>
                <a href="/adherents" class="cta cta-primary">Voir les adhérents</a>
            </div>
        </div>

        <?php if (!empty($prochaines_seances)): ?>
            <div class="prochaines-seances">
                <h2>Prochaines séances</h2>
                <ul>
                    <?php foreach ($prochaines_seances as $seance): ?>
                        <li><?= htmlspecialchars($seance['nom']) ?> - <?= $seance['date'] ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>
</main>