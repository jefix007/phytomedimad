<?php
get_header();
?>
<main>
    <header class="page-header">
        <div class="container">
            <h1>Page introuvable</h1>
            <?php phytomedimad_render_breadcrumbs(); ?>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <p>La page que vous cherchez n’existe pas ou a été déplacée.</p>
            <div class="inline-actions">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">Retour à l’accueil</a>
                <a href="<?php echo esc_url(home_url('/produits/')); ?>" class="btn btn-secondary">Voir les produits</a>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>
