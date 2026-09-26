<?php
$related_products = $args['related_products'] ?? [];
if (empty($related_products)) {
    return;
}
?>
<section class="section">
    <div class="container">
        <h2>Produits associés</h2>
        <div class="related-products">
            <?php foreach ($related_products as $related_product) : ?>
                <?php
                $post = get_post($related_product);
                if (!$post) {
                    continue;
                }
                ?>
                <?php get_template_part('template-parts/product-card', null, ['product' => $post]); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
