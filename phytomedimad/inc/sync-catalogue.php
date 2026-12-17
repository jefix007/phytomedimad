<?php
if (!defined('WP_CLI') || !WP_CLI) {
    return;
}

$products = require __DIR__ . '/catalogue-produits.php';
$image_directory = dirname(__DIR__) . '/assets/images/catalogue';
$valid_slugs = [];
$attachments = [];

foreach ($products as $product) {
    foreach (['title', 'category', 'description', 'benefits', 'source_image'] as $required_key) {
        if (!array_key_exists($required_key, $product)) {
            WP_CLI::error(sprintf('Champ manquant "%s" pour une fiche produit.', $required_key));
        }
    }
    if (
        !is_string($product['title']) ||
        !is_string($product['category']) ||
        !is_string($product['description']) ||
        !is_array($product['benefits']) ||
        (isset($product['packaging']) && !is_string($product['packaging'])) ||
        !is_string($product['source_image'])
    ) {
        WP_CLI::error(sprintf('Données invalides pour "%s".', $product['title']));
    }

    $packaging = $product['packaging'] ?? '';
    $slug = sanitize_title($product['title']);
    if (in_array($slug, $valid_slugs, true)) {
        WP_CLI::error(sprintf('Le nom "%s" apparait plusieurs fois dans le catalogue.', $product['title']));
    }
    $valid_slugs[] = $slug;
    $existing_post = get_page_by_path($slug, OBJECT, 'produit');
    $content = '<p>' . esc_html($product['description']) . '</p>';

    if (!empty($product['benefits'])) {
        $content .= '<h2>Bienfaits principaux</h2><ul>';
        foreach ($product['benefits'] as $benefit) {
            $content .= '<li>' . esc_html($benefit) . '</li>';
        }
        $content .= '</ul>';
    }

    $post_id = wp_insert_post([
        'ID' => $existing_post ? $existing_post->ID : 0,
        'post_type' => 'produit',
        'post_status' => 'publish',
        'post_title' => $product['title'],
        'post_name' => $slug,
        'post_excerpt' => $product['description'],
        'post_content' => $content,
    ], true);

    if (is_wp_error($post_id)) {
        WP_CLI::error(sprintf('Échec de création de "%s" : %s', $product['title'], $post_id->get_error_message()));
    }

    $term = wp_set_object_terms($post_id, $product['category'], 'categorie_produit', false);
    if (is_wp_error($term)) {
        WP_CLI::error(sprintf('Échec de la catégorie de "%s" : %s', $product['title'], $term->get_error_message()));
    }

    update_post_meta($post_id, 'conditionnement', $packaging);
    update_post_meta($post_id, '_conditionnement', 'field_conditionnement');
    update_post_meta($post_id, 'description_courte', $product['description']);
    update_post_meta($post_id, '_description_courte', 'field_description_courte');
    update_post_meta($post_id, 'source_image', $product['source_image']);
    delete_post_meta($post_id, 'prix');
    delete_post_meta($post_id, '_prix');

    if (!isset($attachments[$product['source_image']])) {
        $source_path = $image_directory . '/' . basename($product['source_image']);
        if (!is_file($source_path)) {
            WP_CLI::error(sprintf('Image source introuvable : %s', $source_path));
        }

        $existing_attachment = get_posts([
            'post_type' => 'attachment',
            'post_status' => 'inherit',
            'posts_per_page' => 1,
            'meta_key' => '_phytomedimad_source_image',
            'meta_value' => $product['source_image'],
            'fields' => 'ids',
        ]);

        if ($existing_attachment) {
            $attachment_id = (int) $existing_attachment[0];
        } else {
            $file_contents = file_get_contents($source_path);
            if ($file_contents === false) {
                WP_CLI::error(sprintf('Lecture impossible de l’image source : %s', $source_path));
            }

            $upload = wp_upload_bits(basename($source_path), null, $file_contents);
            if (!empty($upload['error'])) {
                WP_CLI::error(sprintf('Import impossible de "%s" : %s', $source_path, $upload['error']));
            }

            $attachment_id = wp_insert_attachment([
                'post_mime_type' => 'image/jpeg',
                'post_title' => sanitize_text_field(pathinfo($source_path, PATHINFO_FILENAME)),
                'post_status' => 'inherit',
            ], $upload['file'], 0, true);

            if (is_wp_error($attachment_id)) {
                WP_CLI::error(sprintf('Création du média impossible : %s', $attachment_id->get_error_message()));
            }

            require_once ABSPATH . 'wp-admin/includes/image.php';
            $metadata = wp_generate_attachment_metadata($attachment_id, $upload['file']);
            if (empty($metadata)) {
                WP_CLI::error(sprintf('Génération des métadonnées impossible pour "%s".', $source_path));
            }

            wp_update_attachment_metadata($attachment_id, $metadata);
            update_post_meta($attachment_id, '_phytomedimad_source_image', $product['source_image']);
        }

        $attachments[$product['source_image']] = $attachment_id;
    }

    set_post_thumbnail($post_id, $attachments[$product['source_image']]);
}

$stale_products = get_posts([
    'post_type' => 'produit',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'fields' => 'ids',
]);

foreach ($stale_products as $stale_product_id) {
    if (!in_array(get_post_field('post_name', $stale_product_id), $valid_slugs, true)) {
        $result = wp_update_post([
            'ID' => $stale_product_id,
            'post_status' => 'draft',
        ], true);

        if (is_wp_error($result)) {
            WP_CLI::error(sprintf('Archivage impossible du produit #%d : %s', $stale_product_id, $result->get_error_message()));
        }
    }
}

WP_CLI::success(sprintf('%d produits du catalogue synchronisés.', count($products)));
