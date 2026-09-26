<?php
if (!defined('ABSPATH')) {
    exit;
}

function phytomedimad_register_produit_taxonomies() {
    register_taxonomy('categorie_produit', ['produit'], [
        'labels' => [
            'name' => __('Catégories de produits', 'phytomedimad'),
            'singular_name' => __('Catégorie de produit', 'phytomedimad'),
            'menu_name' => __('Catégories', 'phytomedimad'),
            'search_items' => __('Rechercher une catégorie', 'phytomedimad'),
            'all_items' => __('Toutes les catégories', 'phytomedimad'),
            'edit_item' => __('Modifier la catégorie', 'phytomedimad'),
            'update_item' => __('Mettre à jour la catégorie', 'phytomedimad'),
            'add_new_item' => __('Ajouter une catégorie', 'phytomedimad'),
            'new_item_name' => __('Nom de la nouvelle catégorie', 'phytomedimad'),
        ],
        'hierarchical' => true,
        'public' => true,
        'rewrite' => ['slug' => 'categorie-produit'],
        'show_in_rest' => true,
    ]);
}
add_action('init', 'phytomedimad_register_produit_taxonomies', 0);
