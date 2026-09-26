<?php
if (!defined('ABSPATH')) {
    exit;
}

function phytomedimad_render_breadcrumbs() {
    if (is_front_page()) {
        return;
    }

    $items = [
        [
            'label' => __('Accueil', 'phytomedimad'),
            'url' => home_url('/'),
        ],
    ];

    if (is_singular('produit')) {
        $items[] = [
            'label' => __('Produits', 'phytomedimad'),
            'url' => get_post_type_archive_link('produit'),
        ];
        $items[] = [
            'label' => get_the_title(),
            'url' => get_permalink(),
        ];
    } elseif (is_tax('categorie_produit')) {
        $items[] = [
            'label' => __('Produits', 'phytomedimad'),
            'url' => get_post_type_archive_link('produit'),
        ];
        $items[] = [
            'label' => single_term_title('', false),
            'url' => get_term_link(get_queried_object()),
        ];
    } elseif (is_page()) {
        $items[] = [
            'label' => get_the_title(),
            'url' => get_permalink(),
        ];
    } elseif (is_post_type_archive('produit')) {
        $items[] = [
            'label' => __('Produits', 'phytomedimad'),
            'url' => get_post_type_archive_link('produit'),
        ];
    }

    echo '<nav class="breadcrumbs" aria-label="Fil d’Ariane">';
    foreach ($items as $index => $item) {
        if ($index > 0) {
            echo '<span>›</span>';
        }

        $is_current = $index === count($items) - 1;
        if ($is_current) {
            echo '<span>' . esc_html($item['label']) . '</span>';
        } else {
            echo '<a href="' . esc_url($item['url']) . '">' . esc_html($item['label']) . '</a>';
        }
    }
    echo '</nav>';
}
