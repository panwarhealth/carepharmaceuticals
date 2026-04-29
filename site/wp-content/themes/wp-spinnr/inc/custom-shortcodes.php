<?php
/**
 * Custom short codes for this theme
 *
 * @package WP_Spinnr
 */

if ( ! function_exists( 'create_wp_posts' ) ) :
function create_wp_posts( $atts = array() ) {
  
    // set up default parameters
    extract(shortcode_atts(array(
        'type' => 'posts',
        'categories' => '',
        'tags' => '',
        'per_page' => 10,
        'page' => 1,
        'orderby' => 'id',
        'order' => 'desc',
        'display' => 'list',
        'card_class' => 'card-group',
        'author' => '1',
        'date' => '1',
        'exclude' => '',
        'exclude_current' => '0',
        'authors' => '',
        'priority' => '',
        'cat_taxonomy_term' => '',
        'tag_taxonomy_term' => '',
    ), $atts));

    if(in_array($type, ['posts', 'pages'])){
        $type = substr($type, 0, -1);
    }

    $excludes = array();

    if($exclude) {
        $excludes = explode( ',', $exclude );
    }

    if($exclude_current) {
        array_push($excludes, get_the_ID());
    }

    $args = array(
        'post_type' => $type,
        'orderby' => $orderby,
        'order'	 => $order,
        'posts_per_page' => $per_page,
        'paged' => $page,
        'post__not_in' => $excludes,
        'author__in' => $authors ? explode( ',', $authors ) : [],
        'ignore_sticky_posts' => 1
    );

    if(!empty($categories)) {
        if(!empty($cat_taxonomy_term) && $cat_taxonomy_term !== 'category'){
            $args['tax_query'] = array(
                array (
                    'taxonomy' => $cat_taxonomy_term,
                    'field' => 'term_id',
                    'terms' => explode(',', $categories),
                )
            );
        } else {
            $args['cat'] = $categories;
        }
    }
    if(!empty($tags)) {
        if(!empty($tag_taxonomy_term) && $tag_taxonomy_term !== 'post_tag'){
            $args['tax_query'] = array(
                array (
                    'taxonomy' => $tag_taxonomy_term,
                    'field' => 'term_id',
                    'terms' => explode(',', $tags),
                )
            );
        } else {
            $args['tag_id'] = $tags;
        }
    }

    $posts = new WP_Query($args);
    $hasAuthor = '';
    $hasDate = '';
    $delimiter = '';
    // $html = '<pre>'.print_r($posts).'</pre>';
    $html = '';

    if($priority) {
        // prioritize
        $priority_ids = explode(",", $priority);
        $priority_posts = array();
        $non_priority_posts = array();
        foreach($posts->posts as $p){
            if(in_array($p->ID, $priority_ids)){
                $priority_posts[] = $p;
            } else {
                $non_priority_posts[] = $p;
            }
        }
        $posts->posts = array_merge($priority_posts, $non_priority_posts);
    }
    switch($display){
        case "responsive-tw":
            if ( $posts->have_posts() ) {
                $html .= '<div class="flex flex-wrap">';
                while ( $posts->have_posts() ) {
                    if ($author == '1') $hasAuthor = get_the_author();
                    if ($date == '1' and $author == '1') $delimiter = ' - ';
                    if ($date == '1') $hasDate = get_the_date();
                    $posts->the_post();
                    $featured_img_url = get_the_post_thumbnail_url(get_the_ID(),'full'); 
                    $html .= '<div class="'.$card_class.'"><div class="p-4 h-full"><div class="flex flex-col overflow-hidden rounded-lg shadow-lg h-full">';
                    if($featured_img_url) {
                        $html .= '<a href="'.get_the_permalink().'"><img class="block object-cover h-48 w-full" src="'.$featured_img_url.'" alt="'.get_the_title().'"></a>';
                    }
                    $html .= '<header class="flex items-center justify-between leading-tight p-2 md:p-4"><h5 class="text-lg text-semibold"><a class="no-underline hover:underline text-black" href="'.get_the_permalink().'">'.get_the_title().'</a></h5></header>';
                    $html .= '<div class="p-2 md:p-4 flex-auto h-auto">'.get_the_excerpt().'</div>';
                    $html .= '<a href="'.get_the_permalink().'" class="p-2 md:p-4">Read more</a>';
                    if($hasAuthor || $hasDate) {
                        $html .= '<footer class="flex items-center justify-between leading-none p-2 md:p-4 bg-gray-100"><a class="flex items-center no-underline hover:underline text-black" href="'.get_the_permalink().'"><p class="ml-2 text-sm">'.$hasAuthor.$delimiter.$hasDate.'</p></a></footer>';
                    }
                    $html .= '</div></div></div>';
                }
                $html .= '</div>';
            }
            wp_reset_postdata();
        break;
        case "responsive":
            if ( $posts->have_posts() ) {
                $html .= '<div class="row">';
                while ( $posts->have_posts() ) {
                    if ($author == '1') $hasAuthor = get_the_author();
                    if ($date == '1' and $author == '1') $delimiter = ' - ';
                    if ($date == '1') $hasDate = get_the_date();
                    $posts->the_post();
                    $featured_img_url = get_the_post_thumbnail_url(get_the_ID(),'full'); 
                    $html .= '<div class="'.$card_class.' mb-3"><div class="card h-100">';
                    if($featured_img_url) {
                        $html .= '<img class="card-img-top" src="'.$featured_img_url.'" alt="'.get_the_title().'">';
                    }
                    $html .= '<div class="card-body"><h5 class="card-title">'.get_the_title().'</h5>';
                    $html .= '<div class="card-text">'.get_the_excerpt().'</div>';
                    $html .= '<a href="'.get_the_permalink().'" class="stretched-link">Read more</a>';
                    $html .= '</div>';
                    if($hasAuthor || $hasDate) {
                        $html .= '<div class="card-footer"><small class="text-muted">'.$hasAuthor.$delimiter.$hasDate.'</small></div>';
                    }
                    $html .= '</div></div>';
                }
                $html .= '</div>';
            }
            wp_reset_postdata();
        break;
        case "grid":
            if ( $posts->have_posts() ) {
                $html .= '<div class="'.$card_class.'">';
                while ( $posts->have_posts() ) {
                    if ($author == '1') $hasAuthor = get_the_author();
                    if ($date == '1' and $author == '1') $delimiter = ' - ';
                    if ($date == '1') $hasDate = get_the_date();
                    $posts->the_post();
                    $featured_img_url = get_the_post_thumbnail_url(get_the_ID(),'full'); 
                    $html .= '<div class="card">';
                    if($featured_img_url) {
                        $html .= '<img class="card-img-top" src="'.$featured_img_url.'" alt="'.get_the_title().'">';
                    }
                    $html .= '<div class="card-body"><h5 class="card-title">'.get_the_title().'</h5>';
                    $html .= '<div class="card-text">'.get_the_excerpt().'</div>';
                    $html .= '<a href="'.get_the_permalink().'" class="stretched-link">Read more</a>';
                    $html .= '</div>';
                    if($hasAuthor || $hasDate) {
                        $html .= '<div class="card-footer"><small class="text-muted">'.$hasAuthor.$delimiter.$hasDate.'</small></div>';
                    }
                    $html .= '</div>';
                }
                $html .= '</div>';
            }
            wp_reset_postdata();
        break;
        case "portfolio1":
			if ( $posts->have_posts() ) {
                $html .= '<div class="section portfolio-grid">';
				$html .= '<div class="container-fluid mx-0 px-0">';
				$html .= '<div class="row px-0 mx-0">';
                while ( $posts->have_posts() ) {
                    $posts->the_post();
					$tags = get_the_tags();
                    $featured_img_url = get_the_post_thumbnail_url(get_the_ID(),'full'); 
                    $html .= '<div class="col-md-4 col-6 cont-bg-img bg-dark fh-md d-flex mx-0 px-0 py-md-0">';
                    if ( function_exists('get_field') ) { // for acf only
                        if(get_field('grid_image')) {
                            $html .= '<img class="cont-bg-img" src="'.get_field('grid_image').'" alt="'.get_the_title().'" />';
                        }
                    } else {
                        if($featured_img_url) {
                            $html .= '<img class="cont-bg-img" src="'.$featured_img_url.'" alt="'.get_the_title().'" />';
                        }
                    }
					$html .= '<div class="py-2 container linear-gradient-top-bottom"><a href="'.get_the_permalink().'" class="stretched-link">';
                    $html .= '<h4>'.$tags[0]->name.'</h4>';
                    $html .= '<p>'.get_the_title().'</p>';
                    $html .= '</a></div></div>';
                }
                $html .= '</div></div></div>';
            }
            wp_reset_postdata();
        break;
        case "responsive-tw-ui":
            
            $wrapper_class_array = [
                
                'tw-wp-posts-2-column'      => 'grid gap-16 lg:grid-cols-2 lg:gap-x-5 lg:gap-y-12',
                'tw-wp-posts-3-column'      => 'grid gap-16 pt-12 lg:grid-cols-3 lg:gap-x-5 lg:gap-y-12',
            ];

            
            if ( $posts->have_posts() ) {

                $categories_filtered    = [];
                $categories_nav_html    = '';
                $post_class_category    = [];
                

                if($card_class == 'tw-wp-posts-3-column-tiles-with-control'){
                    $current_timestamp          = strtotime('now');
                    $categories_nav_class       = 'categories_nav_'.$current_timestamp;
                    $card_wrapper_class         = 'card_wrapper_'.$current_timestamp;

                    while ( $posts->have_posts() ) { // get all categories of the posts only
                        $posts->the_post();
                        $post_categories = get_the_category();
                        foreach($post_categories as $pc){
                            if(!isset($categories_filtered[$pc->term_id])){
                                $categories_filtered[$pc->term_id] = $pc;
                            }
                        }
                    }


                    $categories_nav_html = '<div class="flex flex-wrap">';

                        $categories_nav_html .= '<ul class="flex flex-wrap items-center mx-auto uppercase font-semibold text-xs justify-center">';
                            $categories_nav_html .= '<li class="mx-5 mb-5"><a href="#" class="'.$categories_nav_class .'" data-category="all">Show All</a></li>';
                            foreach($categories_filtered as $category){
                                if($category->slug == 'uncategorized'){
                                    continue;
                                }
                                $categories_nav_html .= '<li class="mx-5 mb-5"><a href="#" class="'.$categories_nav_class .' text-gray-300" data-category="'.$category->slug.'">'.$category->name.'</a></li>';
                            }
                        $categories_nav_html .= '</ul>';
                    $categories_nav_html .= '</div>';
                    $categories_nav_html .= "
                    <script type=\"text/javascript\">
                    (function($){
                        $('.".$categories_nav_class ."').click(function(e) {
                            let el = $(this);
                            $('.".$categories_nav_class ."').addClass('text-gray-300');
                            $(this).removeClass('text-gray-300');
                            e.preventDefault();
                            $('.".$card_wrapper_class."').hide();
                            if($(this).data('category') == 'all'){
                                $('.".$card_wrapper_class."').fadeIn();
                            }
                            else{
                                $('.".$card_wrapper_class.".case-studies-category-'+$(this).data('category')).fadeIn();
                            }
                        }) 
                    }(jQuery))
                    </script>
                    ";
                    
                    $html .= $categories_nav_html;
                }

                $html .= '<div class="flex flex-wrap">';

                if(isset($wrapper_class_array[$card_class])){
                    $html .= '<div class="'.$wrapper_class_array[$card_class].'">';
                }

                while ( $posts->have_posts() ) {
                    
                    if ($author == '1') $hasAuthor = get_the_author();
                    if ($date == '1' and $author == '1') $delimiter = ' - ';
                    if ($date == '1') $hasDate = get_the_date();

                    
                    $posts->the_post();
                    $featured_img_url = get_the_post_thumbnail_url(get_the_ID(),'full'); 
                    
                    if($card_class == 'tw-wp-posts-3-column-cards-flat'){
                        
                            $html .= '<div class="lg:w-1/3 w-100 md:w-full"><div class="p-4 h-full"><div class="flex flex-col overflow-hidden shadow-lg h-full relative border border-gray-200">';
                            if($featured_img_url) {
                                $html .= '<a href="'.get_the_permalink().'" class="overflow-hidden"><img class="block object-cover h-120 lg:h-80 w-full transform hover:scale-110 transition duration-500 ease-in-out" src="'.$featured_img_url.'" alt="'.get_the_title().'"></a>';
                                if(isset($hasDate) && $hasDate){
                                    $html .= '<div class="absolute font-mono text-white top-3 left-5"><div class="font-extrabold text-6xl">'.get_the_date('j').'</div><div class="uppercase font-mono text-sm font-bold">'.get_the_date('M Y').'</div></div>';
                                }
                            }
                            $html .= '<header class="flex items-center justify-between leading-tight px-9 pt-9 pb-5"><h4 class="text-xl font-extrabold"><a class="no-underline hover:underline text-black" href="'.get_the_permalink().'">'.get_the_title().'</a></h4></header>';
                            $html .= '<div class="px-9 flex-auto h-auto pb-9 font-mono text-sm leading-7">'.get_the_excerpt().'</div>';
                            $html .= '</div></div></div>';
                        
                    }
                    elseif($card_class == 'tw-wp-posts-2-column'){
                        
                        $html .= "<div>";
                        if(isset($hasDate) && $hasDate){
                            $html .= '<p class="text-sm text-gray-500"><time>'.get_the_date('j M Y').'</time></p>';
                        }
                        $html .= '<a href="'.get_the_permalink().'" class="mt-2 block">
                            <p class="text-xl font-semibold text-gray-900">'.get_the_title().'</p>
                            <p class="mt-3 text-base text-gray-500">'.get_the_excerpt().'</p>
                        </a>';

                        $html .= '<div class="mt-3">
                            <a href="'.get_the_permalink().'" class="text-base font-semibold text-indigo-600 hover:text-indigo-500">Read full story</a>
                        </div>';
                        $html .= "</div>";
                        
                    }
                    elseif($card_class == 'tw-wp-posts-3-column'){
                        
                        $html .= "<div>";
                        $html .= '<a href="'.get_the_permalink().'" class="mt-4 block">
                            <p class="text-xl font-semibold text-gray-900">'.get_the_title().'</p>
                            <p class="mt-3 text-base text-gray-500">'.get_the_excerpt().'</p>
                        </a>';

                        $html .= '<div class="mt-6 flex items-center">
                            <div>
                                <p class="text-sm font-medium text-gray-900">'.get_the_author().'</p>';
                        if(isset($hasDate) && $hasDate){
                            $html .= '<div class="flex space-x-1 text-sm text-gray-500"><time>'.get_the_date('j M Y').'</time></div>';
                        }
                        $html .= '</div>
                        </div>';

                        $html .= "</div>";
                        
                    }
                    elseif($card_class == 'tw-wp-posts-3-column-cards'){
                        
                        $html .= '<div class="lg:w-1/3 md:w-1/2 w-100"><div class="p-6 h-full"><div class="flex flex-col overflow-hidden shadow-xl h-full relative border border-gray-200 rounded-lg">';
                            if($featured_img_url) {
                                $html .= '<a href="'.get_the_permalink().'"><img class="block object-cover h-48 w-full" src="'.$featured_img_url.'" alt="'.get_the_title().'"></a>';
                            }
                            $html .= '<div class="flex-1 bg-white p-6 flex flex-col justify-between">
                                <div class="flex-1">
                                    <a href="'.get_the_permalink().'" class="block mt-2">
                                        <p class="text-xl font-semibold text-gray-900">'.get_the_title().'</p>
                                        <p class="mt-3 text-base text-gray-500">'.get_the_excerpt().'</p>
                                    </a>
                                </div>
                                <div class="mt-6 flex items-center">
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">'.get_the_author().'</p>';
                                    
                                        if(isset($hasDate) && $hasDate){
                                            $html .= '<div class="flex space-x-1 text-sm text-gray-500"><time>'.get_the_date('j M Y').'</time></div>';
                                        }
                                    $html.= '</div>
                                </div>
                            </div>';
                            
                            $html .= '</div></div></div>';
                        
                    }
                    elseif($card_class == 'tw-wp-posts-4-column-tiles'){
                        
                        $html .= '
                        <div class="w-full md:w-1/2 lg:w-1/4">
                                <div class="overflow-hidden flex h-full">
                                    <div class="overflow-hidden shadow-sm group flex relative transform transition duration-300  ease-in z-20">
                                        <div class="text-center absolute opacity-0 bg-black text-white group-hover:bg-dark-500 group-hover:opacity-100 flex w-full h-full flex-wrap flex">
                                            <div class="self-center mx-auto text-center">
                                                <div class="text-md font-bold"><a href="'.get_the_permalink().'">'.get_the_title().'</a></div>
                                                <div class="font-mono text-xs font-semibold uppercase">'.get_the_category_list(', ').'</div>
                                            </div>
                                        </div>';
                        if($featured_img_url) {
                            $html .= '<a class="w-full w-screen" href="'.get_the_permalink().'"><img class="h-full w-full group-hover:opacity-30 z-10 object-cover transform transition duration-700  ease-out" src="'.$featured_img_url.'" alt="'.get_the_title().'"></a>';
                        }                    
                        $html .= '   </div>
                                </div>
                        </div>
                        ';
                        
                    }
                    elseif($card_class == 'tw-wp-posts-3-column-tiles-with-control'){
                        
                        $post_class_category = [];
                        $post_categories = [];
                        foreach(get_the_category() as $pc){
                            $post_class_category[] = 'case-studies-category-'.$pc->slug;
                            if($pc->slug != 'uncategorized'){
                                $post_categories[] = $pc->name;
                            }
                        }

                        $html .= '
                        <div class="w-full md:w-1/2 lg:w-1/3 '.$card_wrapper_class.' '.implode(' ', $post_class_category).'">
                                <div class="overflow-hidden flex h-full justify-center">
                                    <div class="overflow-hidden shadow-sm group flex relative transform transition duration-300  ease-in z-20 hover:scale-125">
                                        <div class="text-center absolute opacity-0 group-hover:opacity-100 flex w-full h-full flex-wrap flex px-16">
                                            <div class="self-center mx-auto text-center">
                                                <div class="text-md font-bold"><a href="'.get_the_permalink().'">'.get_the_title().'</a></div>
                                                <div class="font-mono text-xs font-semibold uppercase">'.implode(', ',$post_categories).'</div>
                                            </div>
                                        </div>';
                        if($featured_img_url) {
                            $html .= '<a class="w-full w-screen" href="'.get_the_permalink().'"><img class="w-full group-hover:opacity-0 z-10 object-cover transform transition duration-700  ease-out h-full" src="'.$featured_img_url.'" alt="'.get_the_title().'"></a>';
                        }                    
                        $html .= '   </div>
                                </div>
                        </div>
                        ';
                        
                    }
                    else{
                        
                    }
                }
                if(isset($wrapper_class_array[$card_class])){
                    $html .= '</div>';
                }
                $html .= '</div>';
                wp_reset_postdata();
            }
        break;
        default:
            if ( $posts->have_posts() ) {
                $html .= '<ul>';
                while ( $posts->have_posts() ) {
                    $posts->the_post();
                    $html .= '<li><a href="'. get_the_permalink() .'">' . get_the_title() . '</a></li>';
                }
                $html .= '</ul>';
            }
            wp_reset_postdata();
        break;
    }

    return $html;
}
add_shortcode('wp-posts', 'create_wp_posts');
endif;

if ( ! function_exists( 'create_wp_taxonomy' ) ) :
function create_wp_taxonomy( $atts = array() ) {
  
    // set up default parameters
    extract(shortcode_atts(array(
        'type' => 'categories',
        'orderby' => 'id',
        'order' => 'desc',
        'hide_empty' => 0,
    ), $atts));

    $args = array(
        'hide_empty' => $hide_empty,
        'orderby' => $orderby,
        'order'	 => $order,
    );

    $request = new WP_REST_Request( 'GET', '/wp/v2/'.$type );
    $request->set_query_params($args);
    $response = rest_do_request( $request );
    $server = rest_get_server();
    $data = $server->response_to_data( $response, false );

    $html = '<ul>';
    foreach($data as $t){
        $html .= '<li><a href="'.esc_url( $t['link'] ).'">'.esc_html( $t['name'] ).'</a></li>';
    }
    $html .= '</ul>';

    return $html;
}
add_shortcode('wp-taxonomy', 'create_wp_taxonomy');
endif;

if ( ! function_exists( 'create_wp_menus' ) ) :
function create_wp_menus( $atts = array() ) {
  
    // set up default parameters
    extract(shortcode_atts(array(
        'display' => 'list',
        'menu' => '',
    ), $atts));

    $html = '';
    $menu_items = wp_get_nav_menu_items( $menu );
    global $wp;

    if($display == 'list'){
        $html = '<ul>';
        foreach($menu_items as $item){
            $html .= '<li '.(rtrim(home_url( $wp->request ), '/') == rtrim($item->url, '/') ? 'class="active"' : '').'><a href="'.esc_url( $item->url ).'">'.esc_html( $item->title ).'</a></li>';
        }
        $html .= '</ul>';
    }
    
    if($type == 'div'){
        foreach($menu_items as $item){
            $html .= '<div class="menu-item '.(rtrim(home_url( $wp->request ), '/') == rtrim($item->url, '/') ? 'active' : '').'"><a href="'.esc_url( $item->url ).'">'.esc_html( $item->title ).'</a></div>';
        }
    }

    return $html;
}
add_shortcode('wp-menus', 'create_wp_menus');
endif;

if ( ! function_exists( 'create_wc_products' ) ) :
function create_wc_products( $atts = array() ) {
    // set up default parameters
    extract(shortcode_atts(array(
        'categories' => '',
        'tags' => '',
        'per_page' => 3,
        'page' => 1,
        'orderby' => 'id',
        'order' => 'desc',
        'display' => 'list',
        'card_class' => 'card-group', // 'card-group', 'card-deck', 'card-columns'
        'exclude' => '',
        'priority' => '',
    ), $atts));
    $excludes = array();
    if($exclude) {
        $excludes = explode( ',', $exclude );
    }
    if(!is_array($categories) && $categories != ''){
        $tmp        = [];
        $tmp[]      = $categories;
        $categories = $tmp;
    }
    if(!is_array($tags) && $tags != ''){
        $tmp        = [];
        $tmp[]      = $tags;
        $tags       = $tmp;
    }
    $cat = [];
    if($categories){
        foreach($categories as $id) {
            $term = get_term_by('id', $id, 'product_cat', 'ARRAY_A');
            if($term) $cat[] = $term['slug'];
        }
    }
    $tag = [];
    if($tags){
        foreach($tags as $id) {
            $term = get_term_by('id', $id, 'product_tag', 'ARRAY_A');
            if($term) $tag[] = $term['slug'];
        }
    }
    $args = array(
        'orderby' => $orderby,
        'order'	 => $order,
        'limit' => $per_page,
        'page' => $page,
        'status' => 'publish',
    );
    if(!empty($cat)) $args['category'] = $cat;
    if(!empty($tag)) $args['tag'] = $tag;
    if(!empty($excludes)) $args['exclude'] = $excludes;
    $products = wc_get_products($args);
    // return '<pre>'.var_dump($products[0]->get_image('woocommerce_thumbnail', ['class'=>'card-img-top'])).'</pre>';
    $html = '';
    if($priority) {
        // prioritize
        $priority_ids = explode(",", $priority);
        $priority_posts = array();
        $non_priority_posts = array();
        foreach($products as $p){
            if(in_array($p->get_id(), $priority_ids)){
                $priority_posts[] = $p;
            } else {
                $non_priority_posts[] = $p;
            }
        }
        $products = array_merge($priority_posts, $non_priority_posts);
    }
    switch($display){
        /*
        <div v-if="pb_data.pb_component_data.display == 'grid-tw' && products.length > 0" class="flex flex-wrap">
            <div v-for="(product, key) in products_sorted" :key="key" :class="[pb_data.pb_component_data.card_class]">
                <div class="p-4 h-full">
                    <div class="flex flex-col overflow-hidden rounded-lg shadow-lg h-full">
                        <a v-if="product.hasOwnProperty('permalink')" :href="product.permalink">
                            <img v-if="product.images.length > 0" class="block object-cover h-48 w-full" :src="product.images[0].src" :alt="product.images[0].alt" />
                            <img v-else class="block object-cover h-48 w-full" src="/storage/files/page_builder/wp_components/woocommerce-placeholder.png" alt="no image" />
                        </a>
                        <header class="flex items-center justify-between leading-tight p-2 md:p-4"><h5 class="text-lg text-semibold"><a href="'.$product->get_permalink().'" class="no-underline hover:underline text-black">'.$product->get_name().'</a></h5></header>
                        <div class="p-2 md:p-4 flex-auto h-auto">'.$product->get_short_description().'</div>
                        <span class="p-2 md:p-4 price">'. number_format(floatval($product->get_price()), 2) .'</span>
                        <a class="p-2 md:p-4" v-if="product.hasOwnProperty('permalink')" :href="product.permalink">Read more</a>
                    </div>
                </div>
            </div>
        </div>
        */
        case "grid-tw":
            $html .= '<div class="flex flex-wrap">';
            foreach( $products as $product ) {
                $html .= '<div class="'.$card_class.'"><div class="p-4 h-full"><div class="flex flex-col overflow-hidden rounded-lg shadow-lg h-full">';
                $html .= '<a href="'.$product->get_permalink().'">'.$product->get_image('woocommerce_thumbnail', ['class'=>'block object-cover h-48 w-full']).'</a>';
                $html .= '<header class="flex items-center justify-between leading-tight p-2 md:p-4"><h5 class="text-lg text-semibold"><a href="'.$product->get_permalink().'" class="no-underline hover:underline text-black">'.$product->get_name().'</a></h5></header>';
                $html .= '<div class="p-2 md:p-4 flex-auto h-auto">'.$product->get_short_description().'</div>';
                $html .= '<span class="p-2 md:p-4 price">'. number_format(floatval($product->get_price()), 2) .'</span>';
                $html .= '<a href="'.$product->get_permalink().'" class="p-2 md:p-4">Read more</a>';
                $html .= '</div></div></div>';
            }
            $html .= '</div>';
        break;
        case "grid":
            $html .= '<div class="'.$card_class.'">';
            foreach( $products as $product ) {
                $html .= '<div class="card">';
                $html .= $product->get_image('woocommerce_thumbnail', ['class'=>'card-img-top']);
                $html .= '<div class="card-body"><h5 class="card-title">'.$product->get_name().'</h5>';
                $html .= '<div class="card-text"><p>'.$product->get_short_description().'</p></div>';
                $html .= '<span class="d-block price">'. number_format(floatval($product->get_price()), 2) .'</span>';
                $html .= '<a href="'.$product->get_permalink().'" class="stretched-link">Read more</a>';
                $html .= '</div></div>';
            }
            $html .= '</div>';
        break;
        default:
            $html .= '<ul class="products">';
            foreach( $products as $product ) {
                $html .= '<li class="product"><a href="'.$product->get_permalink().'">';
                $html .= $product->get_image('woocommerce_thumbnail', ['class'=>'card-img-top']);
                $html .= '<h2>'.$product->get_name().'</h2>';
                $html .= '<span class="d-block price">'. number_format(floatval($product->get_price()), 2) .'</span>';
                $html .= '</a></li>';
            }
            $html .= '</ul>';
        break;
    }
    return $html;
}
add_shortcode('wc-products', 'create_wc_products');
endif;

if ( ! function_exists( 'create_wp_post_list' ) ) :
function create_wp_post_list( $atts = array(), $content = null ) {

    // set up default parameters
    extract(shortcode_atts(array(
        'id' => '',
        'type' => 'posts',
        'categories' => '',
        'tags' => '',
        'orderby' => 'id',
        'order' => 'desc',
        'display_type' => 'filtered',
        'filter_ui' => 'dropdown',
        'filters' => '',
        'per_page' => 100,
        'offset' => 0,
        'container_class' => '',
        'row_class' => '',
        'column_class' => '',
        'cat_taxonomy_term' => '',
        'tag_taxonomy_term' => '',
        'button_container_class' => '',
        'button_class' => '',
        'button_text' => '',
    ), $atts));

    $query_params = [
        'orderby' => $orderby,
        'order' => $order,
        'per_page' => $per_page,
        'offset' => $offset,
        'status' => 'publish',
        'embed' => true,
    ];
    if($display_type == 'showmore') $query_params['per_page']++;
    
    if(!empty($cat_taxonomy_term) && !empty($categories)){
        if($cat_taxonomy_term == 'category'){
            $query_params['categories'] = $categories;
        } else {
            $query_params[$cat_taxonomy_term] = $categories;
        }
    }
    if(!empty($tag_taxonomy_term) && !empty($tags)){
        if($tag_taxonomy_term == 'post_tag'){
            $query_params['tags'] = $tags;
        } else {
            $query_params[$tag_taxonomy_term] = $tags;
        }
    }

    $request = new WP_REST_Request( 'GET', '/wp/v2/'.$type );
    $request->set_query_params($query_params);
    $response = rest_do_request( $request );
    $server = rest_get_server();
    $data = $server->response_to_data( $response, false );
    $html = '';
    
    switch($display_type){
        case "filtered":
            $html .= '<div class="filters wp-post-list-filter-group">';
            foreach(explode(',',$filters) as $filter){
                $terms = get_terms( array(
                    'taxonomy' => $filter,
                    'hide_empty' => true,
                ));
                if($filter_ui == 'list'){
                    $html .= '<ul class="list-filter">';
                    $html .= '<li><a href="#" data-filter="*">All</a></li>';
                    foreach($terms as $f){
                        $html .= '<li><a href="#" data-filter=".'.$f->slug.'">'.$f->name.'</a></li>';
                    }
                    $html .= '</ul>';
                } elseif($filter_ui == 'checkbox') {
                    $html .= '<div class="checkbox-filter">';
                    $html .= '<label class="filter-label">'.get_taxonomy($filter)->label.'</label>';
                    foreach($terms as $f){
                        $html .= '<label><input type="checkbox" name="checkbox-filter[]" value=".'.$f->slug.'" checked="checked" /> '.$f->name.'</label>';
                    }
                    $html .= '</div>';
                } else {
                    $html .= '<select class="dropdown-filter">';
                    $html .= '<option value="*">'.get_taxonomy($filter)->label.'</option>';
                    foreach($terms as $f){
                        $html .= '<option value=".'.$f->slug.'">'.$f->name.'</option>';
                    }
                    $html .= '</select>';
                }
            }
            $html .= '</div>';
            $html .= '<div class="'.$container_class.'"><div id="'.$id.'" class="'.$row_class.'" >';
            foreach($data as $post) {
                $post_filters = [];
                $taxonomy_names = get_post_taxonomies($post['id']);
                foreach($taxonomy_names as $t){
                    $post_terms = get_the_terms($post['id'], $t);
                    if(is_array($post_terms)){
                        foreach($post_terms as $pt){
                            $post_filters[] = $pt->slug;
                        }
                    }
                }
                $html .= '<div class="isotope-element '.$column_class.' '.implode(' ', $post_filters).'">';
                $html .= replace_tags($content, array_flat($post));
                $html .= '</div>';
            }
            $html .= '</div></div>';
        break;

        case "carousel":
            $html .= '<div class="'.$container_class.'"><div id="'.$id.'" class="owl-carousel owl-theme">';
            foreach($data as $post) {
                $html .= '<div class="item">';
                $html .= replace_tags($content, array_flat($post));
                $html .= '</div>';
            }
            $html .= '</div></div>';
        break;

        case "paginated":
        case "normal":
            $html .= '<div class="'.$container_class.'"><div id="'.$id.'" class="'.$row_class.'" >';
            foreach($data as $post) {
                $html .= '<div class="'.$column_class.'">';
                $html .= replace_tags($content, array_flat($post));
                $html .= '</div>';
            }
            $html .= '</div></div>';
        break;

        case "showmore":
            $html .= '<div class="'.$container_class.'"><div id="'.$id.'" class="'.$row_class.'" >';
            for($x = 0; $x < $per_page; $x++) {
                if(array_key_exists($x, $data)){
                    $html .= '<div class="'.$column_class.'">';
                    $html .= replace_tags($content, array_flat($data[$x]));
                    $html .= '</div>';
                }
            }
            $html .= '</div>';
            if(count($data) > $per_page){
                $html .= '<div class="'.$button_container_class.'"><a class="'.$button_class.' spinnr-showmore" data-page="0" data-spinnr-showmore="'.
                base64_encode(json_encode(
                    [
                        'type' => $type,
                        'query_params' => $query_params,
                        'target_id' => $id,
                        'column_class' => $column_class,
                        'content' => $content
                    ]
                ))
                .'">'.$button_text.'</a>';
                $html .= '</div>';
            }
            $html .= '</div>';
        break;
    }
    wp_reset_postdata();
    return $html;
}
add_shortcode('wp-post-list', 'create_wp_post_list');
endif;

if ( ! function_exists( 'create_wp_breadcrumbs' ) ) :
function create_wp_breadcrumbs( $atts = array() ) {
    // set up default parameters
    extract(shortcode_atts(array(
        'homepage_title' => 'Home',
        'separator' => '>',
        'custom_taxonomy' => ''
    ), $atts));
    
    $html = '';

    global $post;
    
    if (!is_front_page()) {
        $html .= '<ul class="wp-breadcrumbs">'; 
        // Home page
        $html .= '<li class="item-home"><a class="bread-link bread-home" href="' . get_home_url() . '" title="' . $homepage_title . '">' . $homepage_title . '</a></li>';
        $html .= '<li class="separator separator-home"> ' . $separator . ' </li>';

        if (is_archive() && !is_tax() && !is_category() && !is_tag()) {

            $html .= '<li class="item-current item-archive"><strong class="bread-current bread-archive">' . post_type_archive_title($prefix, false) . '</strong></li>';
        } else if (is_archive() && is_tax() && !is_category() && !is_tag()) {

            // If post is a custom post type
            $post_type = get_post_type();

            // If it is a custom post type display name and link
            if ($post_type != 'post') {

                $post_type_object = get_post_type_object($post_type);
                $post_type_archive = get_post_type_archive_link($post_type);

                $html .= '<li class="item-cat item-custom-post-type-' . $post_type . '"><a class="bread-cat bread-custom-post-type-' . $post_type . '" href="' . $post_type_archive . '" title="' . $post_type_object->labels->name . '">' . $post_type_object->labels->name . '</a></li>';
                $html .= '<li class="separator"> ' . $separator . ' </li>';
            }

            $custom_tax_name = get_queried_object()->name;
            $html .= '<li class="item-current item-archive"><strong class="bread-current bread-archive">' . $custom_tax_name . '</strong></li>';
        } else if (is_single()) {

            // If post is a custom post type
            $post_type = get_post_type();

            // If it is a custom post type display name and link
            if ($post_type != 'post') {

                $post_type_object = get_post_type_object($post_type);
                $post_type_archive = get_post_type_archive_link($post_type);

                $html .= '<li class="item-cat item-custom-post-type-' . $post_type . '"><a class="bread-cat bread-custom-post-type-' . $post_type . '" href="' . $post_type_archive . '" title="' . $post_type_object->labels->name . '">' . $post_type_object->labels->name . '</a></li>';
                $html .= '<li class="separator"> ' . $separator . ' </li>';
            }

            // Get post category info
            $category = get_the_category();

            if (!empty($category)) {

                // Get last category post is in
                $ar_values = array_values($category);
                $last_category = end($ar_values);

                // Get parent any categories and create array
                $get_cat_parents = rtrim(get_category_parents($last_category->term_id, true, ','), ',');
                $cat_parents = explode(',', $get_cat_parents);

                // Loop through parent categories and store in variable $cat_display
                $cat_display = '';
                foreach ($cat_parents as $parents) {
                    $cat_display .= '<li class="item-cat">' . $parents . '</li>';
                    $cat_display .= '<li class="separator"> ' . $separator . ' </li>';
                }
            }

            // If it's a custom post type within a custom taxonomy
            $taxonomy_exists = taxonomy_exists($custom_taxonomy);
            if (empty($last_category) && !empty($custom_taxonomy) && $taxonomy_exists) {

                $taxonomy_terms = get_the_terms($post->ID, $custom_taxonomy);
                $cat_id = $taxonomy_terms[0]->term_id;
                $cat_nicename = $taxonomy_terms[0]->slug;
                $cat_link = get_term_link($taxonomy_terms[0]->term_id, $custom_taxonomy);
                $cat_name = $taxonomy_terms[0]->name;
            }

            // Check if the post is in a category
            if (!empty($last_category)) {
                $html .= $cat_display;
                $html .= '<li class="item-current item-' . $post->ID . '"><strong class="bread-current bread-' . $post->ID . '" title="' . get_the_title() . '">' . get_the_title() . '</strong></li>';

                // Else if post is in a custom taxonomy
            } else if (!empty($cat_id)) {

                $html .= '<li class="item-cat item-cat-' . $cat_id . ' item-cat-' . $cat_nicename . '"><a class="bread-cat bread-cat-' . $cat_id . ' bread-cat-' . $cat_nicename . '" href="' . $cat_link . '" title="' . $cat_name . '">' . $cat_name . '</a></li>';
                $html .= '<li class="separator"> ' . $separator . ' </li>';
                $html .= '<li class="item-current item-' . $post->ID . '"><strong class="bread-current bread-' . $post->ID . '" title="' . get_the_title() . '">' . get_the_title() . '</strong></li>';
            } else {

                $html .= '<li class="item-current item-' . $post->ID . '"><strong class="bread-current bread-' . $post->ID . '" title="' . get_the_title() . '">' . get_the_title() . '</strong></li>';
            }
        } else if (is_category()) {

            // Category page
            $html .= '<li class="item-current item-cat"><strong class="bread-current bread-cat">' . single_cat_title('', false) . '</strong></li>';
        } else if (is_page()) {

            // Standard page
            if ($post->post_parent) {

                // If child page, get parents 
                $anc = get_post_ancestors($post->ID);

                // Get parents in the right order
                $anc = array_reverse($anc);

                // Parent page loop
                if (!isset($parents)) $parents = null;
                foreach ($anc as $ancestor) {
                    $parents .= '<li class="item-parent item-parent-' . $ancestor . '"><a class="bread-parent bread-parent-' . $ancestor . '" href="' . get_permalink($ancestor) . '" title="' . get_the_title($ancestor) . '">' . get_the_title($ancestor) . '</a></li>';
                    $parents .= '<li class="separator separator-' . $ancestor . '"> ' . $separator . ' </li>';
                }

                // Display parent pages
                $html .= $parents;

                // Current page
                $html .= '<li class="item-current item-' . $post->ID . '"><strong title="' . get_the_title() . '"> ' . get_the_title() . '</strong></li>';
            } else {

                // Just display current page if not parents
                $html .= '<li class="item-current item-' . $post->ID . '"><strong class="bread-current bread-' . $post->ID . '"> ' . get_the_title() . '</strong></li>';
            }
        } else if (is_tag()) {

            // Tag page

            // Get tag information
            $term_id = get_query_var('tag_id');
            $taxonomy = 'post_tag';
            $args = 'include=' . $term_id;
            $terms = get_terms($taxonomy, $args);
            $get_term_id = $terms[0]->term_id;
            $get_term_slug = $terms[0]->slug;
            $get_term_name = $terms[0]->name;

            // Display the tag name
            $html .= '<li class="item-current item-tag-' . $get_term_id . ' item-tag-' . $get_term_slug . '"><strong class="bread-current bread-tag-' . $get_term_id . ' bread-tag-' . $get_term_slug . '">' . $get_term_name . '</strong></li>';
        } elseif (is_day()) {

            // Day archive

            // Year link
            $html .= '<li class="item-year item-year-' . get_the_time('Y') . '"><a class="bread-year bread-year-' . get_the_time('Y') . '" href="' . get_year_link(get_the_time('Y')) . '" title="' . get_the_time('Y') . '">' . get_the_time('Y') . ' Archives</a></li>';
            $html .= '<li class="separator separator-' . get_the_time('Y') . '"> ' . $separator . ' </li>';

            // Month link
            $html .= '<li class="item-month item-month-' . get_the_time('m') . '"><a class="bread-month bread-month-' . get_the_time('m') . '" href="' . get_month_link(get_the_time('Y'), get_the_time('m')) . '" title="' . get_the_time('M') . '">' . get_the_time('M') . ' Archives</a></li>';
            $html .= '<li class="separator separator-' . get_the_time('m') . '"> ' . $separator . ' </li>';

            // Day display
            $html .= '<li class="item-current item-' . get_the_time('j') . '"><strong class="bread-current bread-' . get_the_time('j') . '"> ' . get_the_time('jS') . ' ' . get_the_time('M') . ' Archives</strong></li>';
        } else if (is_month()) {

            // Month Archive

            // Year link
            $html .= '<li class="item-year item-year-' . get_the_time('Y') . '"><a class="bread-year bread-year-' . get_the_time('Y') . '" href="' . get_year_link(get_the_time('Y')) . '" title="' . get_the_time('Y') . '">' . get_the_time('Y') . ' Archives</a></li>';
            $html .= '<li class="separator separator-' . get_the_time('Y') . '"> ' . $separator . ' </li>';

            // Month display
            $html .= '<li class="item-month item-month-' . get_the_time('m') . '"><strong class="bread-month bread-month-' . get_the_time('m') . '" title="' . get_the_time('M') . '">' . get_the_time('M') . ' Archives</strong></li>';
        } else if (is_year()) {

            // Display year archive
            $html .= '<li class="item-current item-current-' . get_the_time('Y') . '"><strong class="bread-current bread-current-' . get_the_time('Y') . '" title="' . get_the_time('Y') . '">' . get_the_time('Y') . ' Archives</strong></li>';
        } else if (is_author()) {

            // Auhor archive

            // Get the author information
            global $author;
            $userdata = get_userdata($author);

            // Display author name
            $html .= '<li class="item-current item-current-' . $userdata->user_nicename . '"><strong class="bread-current bread-current-' . $userdata->user_nicename . '" title="' . $userdata->display_name . '">' . 'Author: ' . $userdata->display_name . '</strong></li>';
        } else if (get_query_var('paged')) {

            // Paginated archives
            $html .= '<li class="item-current item-current-' . get_query_var('paged') . '"><strong class="bread-current bread-current-' . get_query_var('paged') . '" title="Page ' . get_query_var('paged') . '">' . __('Page') . ' ' . get_query_var('paged') . '</strong></li>';
        } else if (is_search()) {

            // Search results page
            $html .= '<li class="item-current item-current-' . get_search_query() . '"><strong class="bread-current bread-current-' . get_search_query() . '" title="Search results for: ' . get_search_query() . '">Search results for: ' . get_search_query() . '</strong></li>';
        } elseif (is_404()) {

            // 404 page
            $html .= '<li>' . 'Error 404' . '</li>';
        }

        $html .= '</ul>';

    }
    return $html;
}
add_shortcode('wp-breadcrumbs', 'create_wp_breadcrumbs');
endif;

if ( ! function_exists( 'create_wp_post_content' ) ) :
function create_wp_post_content( $atts = array(), $content = null ) {
    // set up default parameters
    extract(shortcode_atts(array(
        'id' => '',
        'type' => 'posts',
        'post_id' => '',
    ), $atts));

    $request = new WP_REST_Request( 'GET', '/wp/v2/'.$type.'/'.$post_id );
    $response = rest_do_request( $request );
    $server = rest_get_server();
    $data = $server->response_to_data( $response, false );
    $html = $data['raw_html'];
    
    wp_reset_postdata();
    return $html;
}
add_shortcode('wp-post-content', 'create_wp_post_content');
endif;

function replace_tags($string, $data) {
    foreach($data as $key => $value){
        if(strpos($string, '{{'.$key.'}}') !== false){
            $string = str_replace('{{'.$key.'}}', $value, $string);
        }
    }
    return $string;
}

function array_flat($array, $prefix = '') {
    $result = array();
    foreach ($array as $key => $value) {
        $new_key = $prefix . (empty($prefix) ? '' : '.') . $key;
        if (is_array($value)) {
            $result = array_merge($result, array_flat($value, $new_key));
        } else {
            $result[$new_key] = $value;
        }
    }
    return $result;
}