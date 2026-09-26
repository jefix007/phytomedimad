<?php
$product = $args['product'] ?? null;
if (!$product instanceof WP_Post) {
    return;
}

$terms = get_the_terms($product, 'categorie_produit');
$excerpt = wp_trim_words(get_the_excerpt($product), 18);
?>
<article class="product-card">
    <a href="<?php echo esc_url(get_permalink($product)); ?>">
        <?php echo get_the_post_thumbnail($product, 'produit-card', ['alt' => get_the_title($product)]); ?>
    </a>

    <div class="product-card-body">
        <h3><a href="<?php echo esc_url(get_permalink($product)); ?>"><?php echo esc_html(get_the_title($product)); ?></a></h3>
        <p><?php echo esc_html($excerpt); ?></p>

        <?php if (!empty($terms) && !is_wp_error($terms)) : ?>
            <div class="product-meta">
                <?php foreach ($terms as $term) : ?>
                    <span class="badge"><?php echo esc_html($term->name); ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="inline-actions">
            <a href="<?php echo esc_url(get_permalink($product)); ?>" class="btn btn-secondary">Découvrir</a>
        </div>
    </div>
</article>
