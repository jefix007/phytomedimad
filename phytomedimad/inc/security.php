<?php
if (!defined('ABSPATH')) {
    exit;
}

function phytomedimad_sanitize_output($value) {
    return wp_kses_post($value);
}

function phytomedimad_get_default_contact_form_message() {
    return __('Merci pour votre message. Nous vous répondrons dans les meilleurs délais.', 'phytomedimad');
}

function phytomedimad_safe_url($url) {
    return esc_url($url);
}
