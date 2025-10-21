<main>
    <h1><?= htmlspecialchars($activite['nom']) ?></h1>

    <div class="activite-details">
        <p><strong>Description :</strong> <?= htmlspecialchars($activite['description']) ?></p>
        <p><strong>Prix unitaire :</strong> <?= number_format($activite['prixUnitaire'], 2) ?> €</p>
        <p><strong>Coût unitaire :</strong> <?= number_format($activite['coutUnitaire'], 2) ?> €</p>
        <p><strong>Participants :</strong> <?= $activite['participants'] ?></p>
        <p><strong>Nombre de séances :</strong> <?= $activite['nombreSeances'] ?></p>
    </div>

    <h2>Séances à venir</h2>
    <?php if (!empty($seancesAVenir)): ?>
        <ul>
            <?php foreach ($seancesAVenir as $seance): ?>
                <li>
                    <strong><?= date('d/m/Y', strtotime($seance['date'])) ?></strong> -
                    <?= $seance['heureDebut'] ?> à <?= $seance['heureFin'] ?> -
                    <?= $seance['lieu'] ?> -
                    <?= $seance['participants'] ?>/<?= $seance['maxParticipants'] ?> participants
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Aucune séance à venir pour le moment.</p>
    <?php endif; ?>

    <h2>Séances passées</h2>
    <?php if (!empty($seancesPassees)): ?>
        <ul>
            <?php foreach ($seancesPassees as $seance): ?>
                <li>
                    <strong><?= date('d/m/Y', strtotime($seance['date'])) ?></strong> -
                    <?= $seance['heureDebut'] ?> à <?= $seance['heureFin'] ?> -
                    <?= $seance['lieu'] ?> -
                    <?= $seance['participants'] ?>/<?= $seance['maxParticipants'] ?> participants
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Aucune séance passée.</p>
    <?php endif; ?>

    <a href="/activites">Retour à la liste des activités</a>
</main>
