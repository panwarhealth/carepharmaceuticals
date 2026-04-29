<?php
switch(TBST_SPINNR_FRAMEWORK){
	case 'tailwind-2':
		$classes = array(
			'input' => 'shadow-sm sm:text-sm border-gray-300 rounded-md',
			'btn' => 'bg-white py-2 px-3 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50',
		);
		break;
	default:
		$classes = array(
			'input' => 'form-control',
			'btn' => 'btn btn-primary',
		);
		break;
}
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <label>
        <input type="search" class="search-field <?php echo $classes['input'] ?>" placeholder="<?php echo esc_attr_x( 'Search &hellip;', 'placeholder', 'wp-spinnr' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" title="<?php _ex( 'Search for:', 'label', 'wp-spinnr' ); ?>">
    </label>
    <input type="submit" class="search-submit <?php echo $classes['btn'] ?>" value="<?php echo esc_attr_x( 'Search', 'submit button', 'wp-spinnr' ); ?>">
</form>



