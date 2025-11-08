        <?php include_once __DIR__ . '/modale.php' ?>
        <footer>
            <p class="caption">Loisirs&Co ©</p>
        </footer>
        <?php if (isset($currentPage) && $currentPage === 'home'): ?>
            <script>const dashboardData = <?= json_encode($dashboardData); ?></script>
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script src="/assets/js/dashboard.js"></script>
        <?php endif; ?>
        <script src="/assets/js/filtreAdherent.js"></script>
        <script src="/assets/js/starHover.js"></script>
        <script src="/assets/js/getAdherentsList.js"></script>
        <script src="/assets/js/renderModale.js"></script>
        <script src="/assets/js/handleRating.js"></script>
        <script src="/assets/js/handleForm.js"></script>
        <script src="/assets/js/handleDelete.js"></script>
        <script src="/assets/js/main.js"></script>

        </body>

        </html>