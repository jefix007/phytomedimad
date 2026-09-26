<?php
/*
Template Name: Phytothérapie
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

        <section class="section">
            <div class="container">
                <?php the_content(); ?>
            </div>
        </section>
    <?php endwhile; ?>

    <?php get_template_part('template-parts/section-approche'); ?>
</main>
<?php get_footer(); ?>
