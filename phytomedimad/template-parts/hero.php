<?php
$title = $args['title'] ?? get_the_title();
$subtitle = $args['subtitle'] ?? __('Une approche naturelle, fondée sur la science et les plantes.', 'phytomedimad');
$primary_link = $args['primary_link'] ?? home_url('/produits/');
$secondary_link = $args['secondary_link'] ?? home_url('/a-propos/');
$primary_label = $args['primary_label'] ?? __('Découvrir nos produits', 'phytomedimad');
$secondary_label = $args['secondary_label'] ?? __('En savoir plus', 'phytomedimad');
?>
<section class="hero">
    <div class="container hero-grid">
        <div>
            <p class="eyebrow" style="text-transform: uppercase; letter-spacing: 0.12em; font-weight: 700; color: var(--color-primary); margin-bottom: 12px;">PhytoMedimad</p>
            <h1><?php echo esc_html($title); ?></h1>
            <p><?php echo esc_html($subtitle); ?></p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="<?php echo esc_url($primary_link); ?>"><?php echo esc_html($primary_label); ?></a>
                <a class="btn btn-secondary" href="<?php echo esc_url($secondary_link); ?>"><?php echo esc_html($secondary_label); ?></a>
            </div>
        </div>

        <div class="highlight-card">
            <ul class="feature-list">
                <li>Plantes sélectionnées avec rigueur</li>
                <li>Conseils personnalisés et adaptés</li>
                <li>Une formulation naturelle, claire et transparente</li>
            </ul>
        </div>
    </div>
</section>
