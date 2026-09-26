<?php
if (!defined('ABSPATH')) {
    exit;
}

require_once get_template_directory() . '/inc/security.php';
require_once get_template_directory() . '/inc/seo-helpers.php';
require_once get_template_directory() . '/inc/post-types.php';
require_once get_template_directory() . '/inc/taxonomies.php';
require_once get_template_directory() . '/inc/fields.php';
require_once get_template_directory() . '/inc/enqueue.php';

function phytomedimad_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('custom-logo');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    add_theme_support('responsive-embeds');

    register_nav_menus([
        'main' => __('Menu principal', 'phytomedimad'),
        'footer' => __('Menu footer', 'phytomedimad'),
    ]);

    add_image_size('produit-card', 640, 420, true);
}
add_action('after_setup_theme', 'phytomedimad_setup');

function phytomedimad_register_contact_form_handler() {
    if (!isset($_POST['phytomedimad_contact_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['phytomedimad_contact_nonce'])), 'phytomedimad_contact')) {
        return;
    }

    $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
    $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $subject = isset($_POST['subject']) ? sanitize_text_field(wp_unslash($_POST['subject'])) : '';
    $message = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';

    if (empty($name) || empty($email) || empty($message)) {
        wp_safe_redirect(add_query_arg('contact', 'error', wp_get_referer() ?: home_url('/contact/')));
        exit;
    }

    $to = get_option('admin_email');
    $mail_subject = sprintf(__('Nouveau message de contact : %s', 'phytomedimad'), $subject ?: __('Sans objet', 'phytomedimad'));
    $mail_body = "Nom : {$name}\nEmail : {$email}\nObjet : {$subject}\n\nMessage :\n{$message}";

    wp_mail($to, $mail_subject, $mail_body, ['Reply-To: ' . $email]);

    wp_safe_redirect(add_query_arg('contact', 'sent', wp_get_referer() ?: home_url('/contact/')));
    exit;
}
add_action('admin_post_phytomedimad_contact_form', 'phytomedimad_register_contact_form_handler');
add_action('admin_post_nopriv_phytomedimad_contact_form', 'phytomedimad_register_contact_form_handler');

function phytomedimad_get_field_value($field_name, $post_id = false, $default = null) {
    if (function_exists('get_field')) {
        $value = get_field($field_name, $post_id);

        if ($value !== false && $value !== null) {
            return $value;
        }
    }

    if ($post_id && $post_id !== 'option' && $post_id !== 'options') {
        $value = get_post_meta((int) $post_id, $field_name, true);

        if ($value !== '' && $value !== null && $value !== false) {
            return $value;
        }
    }

    return $default;
}

function phytomedimad_get_site_phone() {
    if (function_exists('get_field')) {
        return get_field('telephone', 'option');
    }

    return '';
}

function phytomedimad_get_site_email() {
    if (function_exists('get_field')) {
        return get_field('email', 'option');
    }

    return '';
}

function phytomedimad_get_social_links() {
    $links = [];

    if (function_exists('get_field')) {
        $links = [
            'facebook' => get_field('facebook_url', 'option'),
            'instagram' => get_field('instagram_url', 'option'),
            'tiktok' => get_field('tiktok_url', 'option'),
        ];
    }

    return $links;
}
