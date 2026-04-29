<?php
switch(TBST_SPINNR_FRAMEWORK){
	case 'tailwind-2':
		$classes = array(
            'row1' => 'grid gap-10 row-gap-6 mb-12 sm:grid-cols-2 lg:grid-cols-4 '.get_theme_mod('footer_link_class', 'text-dark'),
			'row2' => get_theme_mod('footer_link_class', 'text-dark'),
			'col1' => 'sm:col-span-2',
			'col2' => 'space-y-2 text-sm',
            'col3' => '',
            'col4' => 'w-full lg:w-1/4',
		);
		break;
	default:
		$classes = array(
			'row1' => 'row '.get_theme_mod('footer_link_class', 'text-dark'),
			'row2' => get_theme_mod('footer_link_class', 'text-dark'),
			'col1' => 'col-12 col-lg-3',
			'col2' => 'col-12 col-lg-3',
            'col3' => 'col-12 col-lg-3',
            'col4' => 'col-12 col-lg-3',
		);
		break;
}
?>
<div class="px-4 pt-20 pb-0 mx-auto md:px-24 lg:px-8">
    <div class="<?php echo $classes['row1']; ?>">
        <div class="<?php echo $classes['col1']; ?>">
            <?php dynamic_sidebar('footer-col-1'); ?>
        </div>
        <div class="<?php echo $classes['col2']; ?>">
            <?php dynamic_sidebar('footer-col-2'); ?>
        </div>
        <div class="<?php echo $classes['col3']; ?>">
            <?php dynamic_sidebar('footer-col-3'); ?>
        </div>
    </div>
    <div class="pt-8 pb-10 border-t <?php echo $classes['row2']; ?>">
        <?php dynamic_sidebar('footer-copyright'); ?>
    </div>
</div>