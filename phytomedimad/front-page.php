<?php
get_header();
?>
<main>
    <?php
    get_template_part('template-parts/hero', null, [
        'title' => __('Une phytothérapie simple, naturelle et bienveillante', 'phytomedimad'),
        'subtitle' => __('Des plantes sélectionnées pour soutenir le quotidien avec clarté, douceur et confiance.', 'phytomedimad'),
        'primary_link' => home_url('/produits/'),
        'secondary_link' => home_url('/phytotherapie/'),
        'primary_label' => __('Découvrir les produits', 'phytomedimad'),
        'secondary_label' => __('Notre approche', 'phytomedimad'),
    ]);
    ?>

    <section class="section">
        <div class="container">
            <h2>Le sens de PhytoMedimad</h2>
            <p>Notre mission est de proposer des solutions naturelles pensées pour accompagner votre équilibre au quotidien, en accord avec votre rythme de vie et vos besoins.</p>
            <div class="inline-actions">
                <a class="btn btn-primary" href="<?php echo esc_url(home_url('/produits/')); ?>">Voir les produits</a>
                <a class="btn btn-secondary" href="<?php echo esc_url(home_url('/contact/')); ?>">Parler à un conseil</a>
            </div>
        </div>
    </section>

    <?php get_template_part('template-parts/section-approche'); ?>

    <section class="section">
        <div class="container">
            <h2>Nos produits phares</h2>
            <div class="product-grid">
                <?php
                $products = new WP_Query([
                    'post_type' => 'produit',
                    'posts_per_page' => 3,
                    'post_status' => 'publish',
                ]);

                if ($products->have_posts()) :
                    while ($products->have_posts()) : $products->the_post();
                        get_template_part('template-parts/product-card', null, ['product' => get_post()]);
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>
