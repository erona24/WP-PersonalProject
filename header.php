<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<header>
    <nav class="site-navigation">
        <a href="<?php echo site_url('/'); ?>">Home</a> | 
        <a href="<?php echo site_url('/about'); ?>">About</a> | 
        <a href="<?php echo site_url('/news'); ?>">News</a> | 
        <a href="<?php echo site_url('/contact'); ?>">Contact</a>
    </nav>
</header>
