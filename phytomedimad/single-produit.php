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
                    $gallery = phytomedimad_get_field_value('galerie_images', get_the_ID());
                    if (!empty($gallery)) : ?>
                        <div class="gallery">
                            <?php foreach ($gallery as $image) : ?>
                                <img src="<?php echo esc_url($image['sizes']['large'] ?? $image['url']); ?>" alt="<?php echo esc_attr($image['alt'] ?? get_the_title()); ?>">
                            <?php endforeach; ?>
                        </div>
                    <?php else : ?>
                        <?php the_post_thumbnail('large', ['alt' => get_the_title()]); ?>
                    <?php endif; ?>

                    <div style="margin-top: 24px;">
                        <h2>Présentation</h2>
                        <?php the_content(); ?>
                    </div>

                    <?php
                    $mode = phytomedimad_get_field_value('mode_utilisation', get_the_ID());
                    if (!empty($mode)) :
                        echo '<div style="margin-top: 28px;">';
                        echo '<h3>Mode d’utilisation</h3>';
                        echo wp_kses_post($mode);
                        echo '</div>';
                    endif;
                    ?>

                    <?php
                    $composition = phytomedimad_get_field_value('composition', get_the_ID());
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
                    <?php $prix = phytomedimad_get_field_value('prix', get_the_ID()); if (!empty($prix)) : ?><p><strong>Prix :</strong> <?php echo esc_html(number_format((float) $prix, 2, ',', ' ') . ' €'); ?></p><?php endif; ?>
                    <?php $nom_botanique = phytomedimad_get_field_value('nom_botanique', get_the_ID()); if (!empty($nom_botanique)) : ?><p><strong>Nom botanique :</strong> <?php echo esc_html($nom_botanique); ?></p><?php endif; ?>
                    <?php $partie = phytomedimad_get_field_value('partie_plante', get_the_ID()); if (!empty($partie)) : ?><p><strong>Partie de la plante :</strong> <?php echo esc_html($partie); ?></p><?php endif; ?>
                    <?php $origine = phytomedimad_get_field_value('origine', get_the_ID()); if (!empty($origine)) : ?><p><strong>Origine :</strong> <?php echo esc_html($origine); ?></p><?php endif; ?>
                    <?php $conditionnement = phytomedimad_get_field_value('conditionnement', get_the_ID()); if (!empty($conditionnement)) : ?><p><strong>Conditionnement :</strong> <?php echo esc_html($conditionnement); ?></p><?php endif; ?>
                    <?php $precautions = phytomedimad_get_field_value('precautions', get_the_ID()); if (!empty($precautions)) : ?><p><strong>Précautions :</strong> <?php echo esc_html($precautions); ?></p><?php endif; ?>
                    <?php $contre = phytomedimad_get_field_value('contre_indications', get_the_ID()); if (!empty($contre)) : ?><p><strong>Contre-indications :</strong> <?php echo esc_html($contre); ?></p><?php endif; ?>

                    <?php
                    $infos = phytomedimad_get_field_value('infos_complementaires', get_the_ID());
                    if (!empty($infos)) :
                        echo '<h3>Informations complémentaires</h3>';
                        echo '<p>' . esc_html($infos) . '</p>';
                    endif;
                    ?>
                </aside>
            </div>
        </section>

        <?php
        $related_products = phytomedimad_get_field_value('produits_associes', get_the_ID());
        if (!empty($related_products)) :
            get_template_part('template-parts/product-related', null, ['related_products' => $related_products]);
        endif;
        ?>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
