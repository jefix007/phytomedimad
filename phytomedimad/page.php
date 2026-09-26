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
                <article class="content-card">
                    <div class="content-card-body">
                        <?php the_content(); ?>
                    </div>
                </article>
            </div>
        </section>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
