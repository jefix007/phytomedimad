<?php
/*
Template Name: Bibliographie
*/
get_header();
?>
<main>
    <?php while (have_posts()) : the_post(); ?>
        <header class="page-header">
            <div class="container">
                <h1><?php the_title(); ?></h1>
                <?php phytomedimad_render_breadcrumbs(); ?>
            </div>
        </header>
    <?php endwhile; ?>

    <section class="section">
        <div class="container">
            <?php
            $products = new WP_Query([
                'post_type' => 'produit',
                'posts_per_page' => -1,
                'orderby' => 'title',
                'order' => 'ASC',
            ]);

            if ($products->have_posts()) :
                while ($products->have_posts()) : $products->the_post();
                    $references = phytomedimad_get_field_value('references_scientifiques', get_the_ID());
                    if (empty($references)) {
                        continue;
                    }

                    echo '<article class="content-card" style="margin-bottom: 24px;">';
                    echo '<div class="content-card-body">';
                    echo '<h3>' . esc_html(get_the_title()) . '</h3>';
                    echo '<ul>';
                    foreach ($references as $reference) {
                        $auteur = !empty($reference['auteur']) ? esc_html($reference['auteur']) : __('Auteur inconnu', 'phytomedimad');
                        $annee = !empty($reference['annee']) ? esc_html((string) $reference['annee']) : '';
                        $titre = !empty($reference['titre']) ? esc_html($reference['titre']) : __('Référence', 'phytomedimad');
                        $lien = !empty($reference['lien']) ? esc_url($reference['lien']) : '';

                        echo '<li>' . $titre . ' — ' . $auteur . ($annee ? ' (' . $annee . ')' : '') . ($lien ? ' — <a href="' . $lien . '" target="_blank" rel="noopener noreferrer">Voir</a>' : '') . '</li>';
                    }
                    echo '</ul>';
                    echo '</div>';
                    echo '</article>';
                endwhile;
                wp_reset_postdata();
            else :
                echo '<p>Aucune référence scientifique enregistrée pour le moment.</p>';
            endif;
            ?>
        </div>
    </section>
</main>
<?php get_footer(); ?>
