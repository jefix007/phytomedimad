<?php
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

        <section class="section">
            <div class="container content-wrap">
                <article class="product-detail">
                    <?php
                    $gallery = get_field('galerie_images');
                    if (!empty($gallery)) : ?>
                        <div class="gallery">
                            <?php foreach ($gallery as $image) : ?>
                                <img src="<?php echo esc_url($image['sizes']['large'] ?? $image['url']); ?>" alt="<?php echo esc_attr($image['alt'] ?? get_the_title()); ?>">
                            <?php endforeach; ?>
                        </div>
                    <?php else : ?>
                        <?php the_post_thumbnail('large'); ?>
                    <?php endif; ?>

                    <div style="margin-top: 24px;">
                        <h2>Présentation</h2>
                        <?php the_content(); ?>
                    </div>

                    <?php
                    $mode = get_field('mode_utilisation');
                    if (!empty($mode)) :
                        echo '<div style="margin-top: 28px;">';
                        echo '<h3>Mode d’utilisation</h3>';
                        echo wp_kses_post($mode);
                        echo '</div>';
                    endif;
                    ?>

                    <?php
                    $composition = get_field('composition');
                    if (!empty($composition)) :
                        echo '<div style="margin-top: 28px;">';
                        echo '<h3>Composition</h3>';
                        echo '<p>' . esc_html($composition) . '</p>';
                        echo '</div>';
                    endif;
                    ?>
                </article>

                <aside class="sidebar-box">
                    <?php $terms = get_the_terms(get_the_ID(), 'categorie_produit'); ?>
                    <?php if (!empty($terms) && !is_wp_error($terms)) : ?>
                        <div class="category-list">
                            <?php foreach ($terms as $term) : ?>
                                <span class="badge"><?php echo esc_html($term->name); ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <h3>Détails</h3>
                    <?php $prix = get_field('prix'); if (!empty($prix)) : ?><p><strong>Prix :</strong> <?php echo esc_html(number_format((float) $prix, 2, ',', ' ') . ' €'); ?></p><?php endif; ?>
                    <?php $nom_botanique = get_field('nom_botanique'); if (!empty($nom_botanique)) : ?><p><strong>Nom botanique :</strong> <?php echo esc_html($nom_botanique); ?></p><?php endif; ?>
                    <?php $partie = get_field('partie_plante'); if (!empty($partie)) : ?><p><strong>Partie de la plante :</strong> <?php echo esc_html($partie); ?></p><?php endif; ?>
                    <?php $origine = get_field('origine'); if (!empty($origine)) : ?><p><strong>Origine :</strong> <?php echo esc_html($origine); ?></p><?php endif; ?>
                    <?php $conditionnement = get_field('conditionnement'); if (!empty($conditionnement)) : ?><p><strong>Conditionnement :</strong> <?php echo esc_html($conditionnement); ?></p><?php endif; ?>
                    <?php $precautions = get_field('precautions'); if (!empty($precautions)) : ?><p><strong>Précautions :</strong> <?php echo esc_html($precautions); ?></p><?php endif; ?>
                    <?php $contre = get_field('contre_indications'); if (!empty($contre)) : ?><p><strong>Contre-indications :</strong> <?php echo esc_html($contre); ?></p><?php endif; ?>

                    <?php
                    $infos = get_field('infos_complementaires');
                    if (!empty($infos)) :
                        echo '<h3>Informations complémentaires</h3>';
                        echo '<p>' . esc_html($infos) . '</p>';
                    endif;
                    ?>
                </aside>
            </div>
        </section>

        <?php
        $related_products = get_field('produits_associes');
        if (!empty($related_products)) :
            get_template_part('template-parts/product-related', null, ['related_products' => $related_products]);
        endif;
        ?>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
