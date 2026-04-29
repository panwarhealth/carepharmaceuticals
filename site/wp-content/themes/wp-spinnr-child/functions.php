<?php

function child_enqueue_styles() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
}
add_action( 'wp_enqueue_scripts', 'child_enqueue_styles' );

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
					/* start: custom link
					 * added: 1 Aug 2022
					 * by: Chris D
					 */
					$tmp_content = $content;
					$external_link = get_post_meta($post['id'], 'external_link', true);
					if($external_link){
						$rep = $external_link.'" target="_blank';
						$tmp_content = str_replace("{{link}}", $rep, $content);
					}
                    $html .= replace_tags($tmp_content, array_flat($post));
					/* end: custom link */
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



// add_action( 'rest_api_init', 'addOrderbySupportRest' );
// function addOrderbySupportRest()
// {
// 	// Add meta your meta field to the allowed values of the REST API orderby parameter
// 	add_filter(
// 		'rest_brands_collection_params',
// 		function( $params ) {
// 			 $fields = ["id","name","count"];
// 			foreach ($fields as $key => $value) {
// 				$params['orderby']['enum'][] = $value;
// 			}
// 			return $params;
// 		},
// 		10,
// 		1
// 	);
// 	add_filter(
// 		'rest_brands_query',
// 		function ( $args, $request ) {
// 			 $fields = ["id","name","count"];
// 			$order_by = $request->get_param( 'orderby' );
// 			if ( isset( $order_by ) && in_array($order_by, $fields)) {
// 				$args['meta_key'] = $order_by;
// 				$args['orderby']  = 'meta_value'; // user 'meta_value_num' for numerical fields
// 			}
// 			return $args;
// 		},
// 		10,
// 		2
// 	);
// }

