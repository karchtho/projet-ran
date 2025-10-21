<main>
    <h1>Gestion des Adhérents</h1>

    <div class="adherents-list">
        <?php if (!empty($adherents)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Âge</th>
                        <th>Ville</th>
                        <th>Activités</th>
                        <th>Dernière participation</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($adherents as $adherent): ?>
                        <tr>
                            <td><?= htmlspecialchars($adherent['nom']) ?></td>
                            <td><?= htmlspecialchars($adherent['prenom']) ?></td>
                            <td><?= $adherent['age'] ?></td>
                            <td><?= htmlspecialchars($adherent['ville']) ?></td>
                            <td><?= implode(', ', $adherent['activites']) ?></td>
                            <td><?= date('d/m/Y', strtotime($adherent['derniere_participation'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Aucun adhérent trouvé.</p>
        <?php endif; ?>
    </div>
</main>