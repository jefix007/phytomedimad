<?php
get_header();
?>
<main>
    <header class="page-header">
        <div class="container">
            <h1><?php post_type_archive_title(); ?></h1>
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
                    <p>Aucun produit disponible pour le moment.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>
