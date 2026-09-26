<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" id="top">
    <div class="container">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="brand" aria-label="Accueil">
            <span class="brand-mark">P</span>
            <span>PhytoMedimad</span>
        </a>

        <nav class="main-nav" aria-label="Menu principal">
            <?php
            if (has_nav_menu('main')) {
                wp_nav_menu([
                    'theme_location' => 'main',
                    'container' => false,
                    'fallback_cb' => false,
                ]);
            } else {
                echo '<ul>'
                    . '<li><a href="' . esc_url(home_url('/')) . '">Accueil</a></li>'
                    . '<li><a href="' . esc_url(home_url('/phytotherapie/')) . '">Phytothérapie</a></li>'
                    . '<li><a href="' . esc_url(home_url('/produits/')) . '">Produits</a></li>'
                    . '<li><a href="' . esc_url(home_url('/bibliographie/')) . '">Bibliographie</a></li>'
                    . '<li><a href="' . esc_url(home_url('/a-propos/')) . '">À propos</a></li>'
                    . '<li><a href="' . esc_url(home_url('/contact/')) . '">Contact</a></li>'
                    . '</ul>';
            }
            ?>
        </nav>

        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-primary">Nous contacter</a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="menu-main">Menu</button>
    </div>
</header>
