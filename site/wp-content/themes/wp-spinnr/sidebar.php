<?php
/**
 * The sidebar containing the main widget area
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WP_Spinnr
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
switch(TBST_SPINNR_FRAMEWORK){
	case 'tailwind-2':
		$classes = array(
			'col-4' => 'w-full lg:w-1/3 pt-6'
		);
		break;
	default:
		$classes = array(
			'col-4' => 'col-sm-12 col-lg-4 pt-4'
		);
		break;
}
?>

<aside id="secondary" class="widget-area <?php echo $classes['col-4'] ?>" role="complementary">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside><!-- #secondary -->
