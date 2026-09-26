<?php
get_header();
$term = get_queried_object();
?>
<main>
    <header class="page-header">
        <div class="container">
            <h1><?php echo esc_html($term->name ?? __('Catégorie', 'phytomedimad')); ?></h1>
            <?php phytomedimad_render_breadcrumbs(); ?>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <div class="product-grid">
                <?php if (have_posts()) : ?>
                    <?php while (have_posts()) : the_post(); ?>
                        <?php get_template_part('template-parts/product-card', null, ['product' => get_post()]); ?>
                    <?php endwhile; ?>
                <?php else : ?>
                    <p>Aucun produit dans cette catégorie pour le moment.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>
