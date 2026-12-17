<?php
$product = $args['product'] ?? null;
if (!$product instanceof WP_Post) {
    return;
}

$terms = get_the_terms($product, 'categorie_produit');
$excerpt = get_the_excerpt($product);
if (empty($excerpt)) {
    $excerpt = wp_strip_all_tags(get_the_content(null, false, $product));
}
$excerpt = wp_trim_words($excerpt, 18);

$price = phytomedimad_get_field_value('prix', $product->ID, get_post_meta($product->ID, 'prix', true));
if ($price === false || $price === null || $price === '') {
    $price = get_post_meta($product->ID, 'prix', true);
}
$formatted_price = is_numeric($price) ? number_format((float) $price, 2, ',', ' ') . ' €' : esc_html($price);
?>
<article class="product-card">
    <a href="<?php echo esc_url(get_permalink($product)); ?>" class="product-card-image">
        <?php echo get_the_post_thumbnail($product, 'produit-card', ['alt' => get_the_title($product)]); ?>
    </a>

    <div class="product-card-body">
        <div class="product-card-header">
            <?php if (!empty($terms) && !is_wp_error($terms)) : ?>
                <div class="product-meta">
                    <?php foreach (array_slice($terms, 0, 2) as $term) : ?>
                        <span class="badge"><?php echo esc_html($term->name); ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <?php if ($price !== false && $price !== null && $price !== '') : ?>
                <div class="product-price"><?php echo esc_html($formatted_price); ?></div>
            <?php endif; ?>
        </div>

        <h3><a href="<?php echo esc_url(get_permalink($product)); ?>"><?php echo esc_html(get_the_title($product)); ?></a></h3>
        <p><?php echo esc_html($excerpt); ?></p>

        <div class="inline-actions">
            <a href="<?php echo esc_url(get_permalink($product)); ?>" class="btn btn-secondary">Découvrir</a>
        </div>
    </div>
</article>
