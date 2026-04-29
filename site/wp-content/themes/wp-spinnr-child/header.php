<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WP_Spinnr
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="profile" href="http://gmpg.org/xfn/11">
<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<div id="page" class="site">
    <a class="skip-link <?php echo TBST_SPINNR_FRAMEWORK == 'tailwind-2' ? 'sr-only' : 'screen-reader-text'?>" href="#content"><?php esc_html_e( 'Skip to content', 'wp-spinnr' ); ?></a>
    <header id="header" class="site-header <?php echo get_theme_mod( 'header_type', 'header1' ); ?> navbar-static-top <?php echo get_theme_mod( 'header_class', 'bg-light' ); ?>" role="banner">
        <div class="<?php echo TBST_SPINNR_FRAMEWORK == 'tailwind-2' ? 'px-4 py-5 mx-auto container md:px-24 lg:px-8' : 'container'?>">
        <?php
            get_template_part( 'template-parts/'.get_theme_mod('header_type', 'header1'));
        ?>
        </div>
    </header><!-- #masthead -->
	<div id="content" class="site-content">