<footer class="site-footer">
    <div class="container">
        <div>
            <strong>PhytoMedimad</strong>
            <p>Conseils, solutions naturelles et accompagner chaque démarche de santé.</p>
        </div>

        <nav aria-label="Menu footer">
            <?php
            if (has_nav_menu('footer')) {
                wp_nav_menu([
                    'theme_location' => 'footer',
                    'container' => false,
                    'menu_class' => 'footer-links',
                    'fallback_cb' => false,
                ]);
            } else {
                echo '<div class="footer-links">'
                    . '<a href="' . esc_url(home_url('/')) . '">Accueil</a>'
                    . '<a href="' . esc_url(home_url('/produits/')) . '">Produits</a>'
                    . '<a href="' . esc_url(home_url('/mentions-legales/')) . '">Mentions légales</a>'
                    . '<a href="' . esc_url(home_url('/politique-de-confidentialite/')) . '">Confidentialité</a>'
                    . '<a href="' . esc_url(home_url('/gestion-des-cookies/')) . '">Cookies</a>'
                    . '</div>';
            }
            ?>
        </nav>

        <ul class="social-list">
            <?php $social_links = phytomedimad_get_social_links(); ?>
            <?php if (!empty($social_links['facebook'])) : ?><li><a href="<?php echo esc_url($social_links['facebook']); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">f</a></li><?php endif; ?>
            <?php if (!empty($social_links['instagram'])) : ?><li><a href="<?php echo esc_url($social_links['instagram']); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram">i</a></li><?php endif; ?>
            <?php if (!empty($social_links['tiktok'])) : ?><li><a href="<?php echo esc_url($social_links['tiktok']); ?>" target="_blank" rel="noopener noreferrer" aria-label="TikTok">t</a></li><?php endif; ?>
        </ul>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
