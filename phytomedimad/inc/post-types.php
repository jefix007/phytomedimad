<?php
if (!defined('ABSPATH')) {
    exit;
}

function phytomedimad_register_produit_post_type() {
    register_post_type('produit', [
        'labels' => [
            'name' => __('Produits', 'phytomedimad'),
            'singular_name' => __('Produit', 'phytomedimad'),
            'menu_name' => __('Produits', 'phytomedimad'),
            'add_new_item' => __('Ajouter un produit', 'phytomedimad'),
            'edit_item' => __('Modifier le produit', 'phytomedimad'),
            'search_items' => __('Rechercher un produit', 'phytomedimad'),
            'not_found' => __('Aucun produit trouvé', 'phytomedimad'),
        ],
        'public' => true,
        'has_archive' => true,
        'rewrite' => ['slug' => 'produits'],
        'menu_icon' => 'dashicons-carrot',
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'show_in_rest' => true,
        'menu_position' => 5,
        'taxonomies' => ['categorie_produit'],
    ]);
}
add_action('init', 'phytomedimad_register_produit_post_type');
