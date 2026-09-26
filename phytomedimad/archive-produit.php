<?php
get_header();

$search = isset($_GET['search']) ? sanitize_text_field(wp_unslash($_GET['search'])) : '';
$view = isset($_GET['view']) && in_array($_GET['view'], ['card', 'list'], true) ? sanitize_key($_GET['view']) : 'card';
$paged = max(1, absint($_GET['paged'] ?? get_query_var('paged') ?: get_query_var('page') ?: 1));

$query_args = [
    'post_type' => 'produit',
    'post_status' => 'publish',
    'posts_per_page' => 12,
    'paged' => $paged,
    'orderby' => 'title',
    'order' => 'ASC',
];

if ($search !== '') {
    $query_args['s'] = $search;
}

$product_query = new WP_Query($query_args);
$pagination_base = add_query_arg([
    'search' => $search !== '' ? $search : null,
    'view' => $view,
    'paged' => '%#%',
], get_post_type_archive_link('produit'));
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
            <form class="products-toolbar" method="get" action="<?php echo esc_url(get_post_type_archive_link('produit')); ?>">
                <div class="products-search">
                    <input type="search" name="search" value="<?php echo esc_attr($search); ?>" placeholder="Rechercher un produit..." aria-label="Rechercher un produit">
                </div>
                <div class="products-view-switch" role="group" aria-label="Choix de l’affichage">
                    <label>
                        <input type="radio" name="view" value="card" <?php checked($view, 'card'); ?> onchange="this.form.submit()">
                        <span>Cartes</span>
                    </label>
                    <label>
                        <input type="radio" name="view" value="list" <?php checked($view, 'list'); ?> onchange="this.form.submit()">
                        <span>Liste</span>
                    </label>
                </div>
                <button type="submit" class="btn btn-primary">Rechercher</button>
            </form>

            <?php if ($product_query->have_posts()) : ?>
                <div class="product-catalog product-catalog--<?php echo esc_attr($view); ?>">
                    <?php while ($product_query->have_posts()) : $product_query->the_post(); ?>
                        <?php get_template_part('template-parts/product-card', null, ['product' => get_post()]); ?>
                    <?php endwhile; ?>
                </div>

                <?php
                $pagination = paginate_links([
                    'base' => str_replace(999999999, '%#%', esc_url($pagination_base)),
                    'format' => '',
                    'current' => max(1, $product_query->query_vars['paged']),
                    'total' => $product_query->max_num_pages,
                    'prev_text' => __('« Précédent', 'phytomedimad'),
                    'next_text' => __('Suivant »', 'phytomedimad'),
                    'type' => 'list',
                ]);
                if ($pagination) :
                    echo '<nav class="pagination-nav" aria-label="Pagination">' . $pagination . '</nav>';
                endif;
                ?>
            <?php else : ?>
                <p>Aucun produit ne correspond à votre recherche pour le moment.</p>
            <?php endif; ?>

            <?php wp_reset_postdata(); ?>
        </div>
    </section>
</main>
<?php get_footer(); ?>
