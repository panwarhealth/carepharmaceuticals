<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package WP_Spinnr
 */

get_header(); 

switch(TBST_SPINNR_FRAMEWORK){
	case 'tailwind-2':
		$classes = array(
			'container' => 'container mx-auto py-6',
			'row' => 'flex',
			'col-12' => 'w-full'
		);
		break;
	default:
		$classes = array(
			'container' => 'container py-4',
			'row' => 'row',
			'col-12' => 'col-12'
		);
		break;
}
?>

<div class="<?php echo $classes['container'] ?>">
	<div class="<?php echo $classes['row'] ?>">
		<div class="<?php echo $classes['col-12'] ?>">
			<section class="error-404 not-found <?php echo TBST_SPINNR_FRAMEWORK == 'tailwind-2' ? 'prose' : ''?>">
				<header class="page-header">
					<h1 class="page-title"><?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'wp-spinnr' ); ?></h1>
				</header><!-- .page-header -->

				<div class="page-content">
					<p><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'wp-spinnr' ); ?></p>

					<?php
						get_search_form();
					?>

				</div><!-- .page-content -->
			</section><!-- .error-404 -->
		</div><!-- .col-12 -->
	</div><!-- .row -->
</div><!-- .container -->

<?php
get_footer();
