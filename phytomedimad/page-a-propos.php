<?php
/*
Template Name: À propos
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
            <div class="container content-wrap">
                <article class="content-card">
                    <div class="content-card-body">
                        <?php the_content(); ?>
                    </div>
                </article>
                <aside class="sidebar-box">
                    <h3>Notre philosophie</h3>
                    <p>Nous croyons en une approche naturelle, humanisée et informée, pour soutenir les personnes dans leur équilibre de vie.</p>
                    <?php get_template_part('template-parts/social-links'); ?>
                </aside>
            </div>
        </section>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
