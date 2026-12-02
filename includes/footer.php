</main>
<footer class="footer">
    <?= e(site_name()) ?> &copy; <?= date('Y') ?>
    &middot; <a href="cgu">CGU</a>
    &middot; <a href="confidentialite">Confidentialité et cookies</a>
    <?php $gh = SiteSetting::get('github_url'); if ($gh !== ''): ?>
        &middot; <a href="<?= e($gh) ?>" target="_blank" rel="noopener noreferrer">GitHub</a>
    <?php endif; ?>
    &middot; <a href="https://www.gnu.org/licenses/agpl-3.0.html" target="_blank" rel="noopener noreferrer">AGPL-3.0</a>
</footer>
<div class="cookie-notice" id="cookie-notice" hidden>
    <p>Ce site n'utilise que des cookies nécessaires à son fonctionnement (connexion) et mémorise votre thème. Aucun suivi publicitaire. <a href="confidentialite">En savoir plus</a></p>
    <button type="button" id="cookie-ok" class="small">OK</button>
</div>
<script src="assets/js/cookie-notice.js" defer></script>
</body>
</html>