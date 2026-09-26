<?php
get_header();
?>
<main>
    <header class="page-header">
        <div class="container">
            <h1><?php bloginfo('name'); ?></h1>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <article class="content-card" style="margin-bottom: 24px;">
                        <div class="content-card-body">
                            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                            <?php the_excerpt(); ?>
                        </div>
                    </article>
                <?php endwhile; ?>
            <?php else : ?>
                <p>Aucun contenu disponible pour le moment.</p>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php get_footer(); ?>
