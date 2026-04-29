<?php

get_header();
while ( have_posts() ) : the_post();

	$post_id = get_the_ID();
	$meta_key = 'external_link';


	if(get_field('external_link')) {
		$meta_value = get_field('external_link');
		update_post_meta($post_id, $meta_key, $meta_value);
	}
	else {
		delete_post_meta($post_id, $meta_key);
	}

	get_template_part( 'template-parts/content', 'blank' );

endwhile; // End of the loop.
get_footer();
