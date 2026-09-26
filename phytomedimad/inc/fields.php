<?php
if (!defined('ABSPATH')) {
    exit;
}

if (function_exists('acf_add_options_page')) {
    acf_add_options_page([
        'page_title' => __('Options du site', 'phytomedimad'),
        'menu_title' => __('Options du site', 'phytomedimad'),
        'menu_slug' => 'phytomedimad-options',
        'capability' => 'edit_posts',
        'redirect' => false,
        'position' => 20,
    ]);
}

if (function_exists('acf_add_local_field_group')) {
    acf_add_local_field_group([
        'key' => 'group_fiche_produit',
        'title' => __('Fiche produit', 'phytomedimad'),
        'fields' => [
            [
                'key' => 'field_nom_botanique',
                'label' => __('Nom botanique', 'phytomedimad'),
                'name' => 'nom_botanique',
                'type' => 'text',
            ],
            [
                'key' => 'field_partie_plante',
                'label' => __('Partie de la plante utilisée', 'phytomedimad'),
                'name' => 'partie_plante',
                'type' => 'text',
            ],
            [
                'key' => 'field_origine',
                'label' => __('Origine', 'phytomedimad'),
                'name' => 'origine',
                'type' => 'text',
            ],
            [
                'key' => 'field_description_courte',
                'label' => __('Description courte', 'phytomedimad'),
                'name' => 'description_courte',
                'type' => 'textarea',
                'new_lines' => 'br',
            ],
            [
                'key' => 'field_prix',
                'label' => __('Prix', 'phytomedimad'),
                'name' => 'prix',
                'type' => 'number',
                'step' => '0.01',
                'prepend' => '€',
            ],
            [
                'key' => 'field_galerie_images',
                'label' => __('Galerie d’images', 'phytomedimad'),
                'name' => 'galerie_images',
                'type' => 'gallery',
            ],
            [
                'key' => 'field_mode_utilisation',
                'label' => __('Mode d’utilisation', 'phytomedimad'),
                'name' => 'mode_utilisation',
                'type' => 'wysiwyg',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 1,
            ],
            [
                'key' => 'field_conditionnement',
                'label' => __('Présentation / conditionnement', 'phytomedimad'),
                'name' => 'conditionnement',
                'type' => 'text',
            ],
            [
                'key' => 'field_composition',
                'label' => __('Ingrédients / composition', 'phytomedimad'),
                'name' => 'composition',
                'type' => 'textarea',
            ],
            [
                'key' => 'field_precautions',
                'label' => __('Précautions d’emploi', 'phytomedimad'),
                'name' => 'precautions',
                'type' => 'textarea',
            ],
            [
                'key' => 'field_contre_indications',
                'label' => __('Contre-indications', 'phytomedimad'),
                'name' => 'contre_indications',
                'type' => 'textarea',
            ],
            [
                'key' => 'field_references_scientifiques',
                'label' => __('Références scientifiques', 'phytomedimad'),
                'name' => 'references_scientifiques',
                'type' => 'repeater',
                'sub_fields' => [
                    [
                        'key' => 'field_reference_titre',
                        'label' => __('Titre', 'phytomedimad'),
                        'name' => 'titre',
                        'type' => 'text',
                    ],
                    [
                        'key' => 'field_reference_auteur',
                        'label' => __('Auteur', 'phytomedimad'),
                        'name' => 'auteur',
                        'type' => 'text',
                    ],
                    [
                        'key' => 'field_reference_annee',
                        'label' => __('Année', 'phytomedimad'),
                        'name' => 'annee',
                        'type' => 'number',
                    ],
                    [
                        'key' => 'field_reference_lien',
                        'label' => __('Lien / DOI', 'phytomedimad'),
                        'name' => 'lien',
                        'type' => 'url',
                    ],
                ],
            ],
            [
                'key' => 'field_produits_associes',
                'label' => __('Produits associés', 'phytomedimad'),
                'name' => 'produits_associes',
                'type' => 'relationship',
                'post_type' => ['produit'],
                'filters' => ['search'],
                'return_format' => 'object',
            ],
            [
                'key' => 'field_infos_complementaires',
                'label' => __('Informations complémentaires', 'phytomedimad'),
                'name' => 'infos_complementaires',
                'type' => 'textarea',
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'produit',
                ],
            ],
        ],
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
    ]);

    acf_add_local_field_group([
        'key' => 'group_options_site',
        'title' => __('Options du site', 'phytomedimad'),
        'fields' => [
            [
                'key' => 'field_telephone',
                'label' => __('Téléphone', 'phytomedimad'),
                'name' => 'telephone',
                'type' => 'text',
            ],
            [
                'key' => 'field_email',
                'label' => __('Email', 'phytomedimad'),
                'name' => 'email',
                'type' => 'email',
            ],
            [
                'key' => 'field_facebook_url',
                'label' => __('Facebook', 'phytomedimad'),
                'name' => 'facebook_url',
                'type' => 'url',
            ],
            [
                'key' => 'field_instagram_url',
                'label' => __('Instagram', 'phytomedimad'),
                'name' => 'instagram_url',
                'type' => 'url',
            ],
            [
                'key' => 'field_tiktok_url',
                'label' => __('TikTok', 'phytomedimad'),
                'name' => 'tiktok_url',
                'type' => 'url',
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'options_page',
                    'operator' => '==',
                    'value' => 'phytomedimad-options',
                ],
            ],
        ],
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
    ]);
}
