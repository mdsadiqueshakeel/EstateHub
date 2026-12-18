<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<header><div class="wrap row">
<?php get_template_part( 'template-parts/brand' ); ?>
<nav id="navigation" aria-label="Primary"><?php wp_nav_menu( [ 'theme_location'=>'primary', 'fallback_cb'=>'estate_links', 'container'=>false ] ); ?></nav>
<a class="outline" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Get in touch <?php estate_icon('up'); ?></a>
<button class="toggle" aria-label="Menu" aria-controls="navigation" aria-expanded="false"><?php estate_icon('menu'); ?></button>
</div></header>
<main id="main">
