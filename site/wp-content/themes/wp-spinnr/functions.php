<?php
/**
 * WP Spinnr functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WP_Spinnr
 */

/**
 * Load Configuration defaults for Spinnr API connection
 */
require get_template_directory() . '/inc/config.php';
remove_filter( 'the_content', 'wpautop' );

// Authentication
if ( get_option('use_basic_auth') ) {
    // Include basic auth
    include_once(get_template_directory().'/inc/plugins/basic-auth/basic-auth.php');
} else {
    // Include JWT authentication plugin
    include_once(get_template_directory().'/inc/plugins/jwt/jwt-auth.php');
}

/**
 * Auto-create child-theme
 */
require_once( trailingslashit( get_template_directory() ) . 'inc/use-child-theme.php' );

/**
 * API Key status check
 */
if (is_admin()) {
    if (get_option('wp_api_key')) {
        $key_status = json_decode(@file_get_contents(TBST_SPINNR_URL . '/wp-editor/check_wp_api_key/' . get_option('wp_api_key')));
        if($key_status){
            if(property_exists($key_status, 'status') && $key_status->status == 'success' ){
                if (property_exists($key_status, 'version') && $key_status->version !== wp_get_theme('wp-spinnr')->get('Version')) {
                    require_once(trailingslashit(get_template_directory()) . 'inc/updater.php');
                }
            } else {
                add_action('admin_notices', 'wp_spinnr_admin_notice__invalid');
            }
        } else {
            add_action('admin_notices', 'wp_spinnr_admin_connection__problem');
        }
    }
}

/**
 * Admin notice if no API Key is set
 */
function wp_spinnr_admin_notice__invalid()
{
    if (is_admin()) {
?>
        <div class="notice notice-warning is-dismissible">
            <p><?php _e('Invalid WordPress API key.', 'wp-spinnr'); ?> <a href="<?php echo admin_url('themes.php?page=theme-panel'); ?>"><?php _e('Please check your theme settings.', 'wp-spinnr'); ?></a></p>
        </div>
<?php
    }
}

/**
 * Admin notice no API Key
 */
function wp_spinnr_admin_notice__error() {
    if(is_admin()){
        if(!get_option('wp_api_key')){
            echo '<div class="notice notice-error">
                <p>Your Spinnr WP API Key is not set. <a href="'.get_admin_url().'admin.php?page=theme-panel'.'">Input your API Key here.</a></p>
            </div>';
        }
    }
}
add_action( 'admin_notices', 'wp_spinnr_admin_notice__error' );

/**
 * Problem with spinnr connection
 */
function wp_spinnr_admin_connection__problem()
{
    if (is_admin()) {
?>
        <div class="notice notice-error">
            <p>There is a connection error to SPINNR. You might not be able to connect to SPINNR temporarily until this is fixed.</p>
        </div>
<?php
    }
}

if ( ! function_exists( 'wp_spinnr_setup' ) ) :
/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function wp_spinnr_setup() {
	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 */
	load_theme_textdomain( 'wp-spinnr', get_template_directory() . '/languages' );

    /*
	 * Enable theme support.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/
	 */
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'customize-selective-refresh-widgets' );

	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
	add_theme_support( 'html5', array(
		'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ) );
    
    // This theme uses wp_nav_menu() in one location.
	register_nav_menus( array(
        'primary' => esc_html__( 'Primary', 'wp-spinnr' ),
        'social' => esc_html__( 'Social', 'wp-spinnr' ),
        'footer' => esc_html__( 'Footer', 'wp-spinnr' ),
        'subfooter1' => esc_html__( 'Sub Footer 1', 'wp-spinnr' ),
        'subfooter2' => esc_html__( 'Sub Footer 2', 'wp-spinnr' ),
        'subfooter3' => esc_html__( 'Sub Footer 3', 'wp-spinnr' ),
    ) );

    // add default social menu
    $socialmenu = 'Spinnr Social Menu';
    $socialmenulocation = 'social';
    $menu_exists = wp_get_nav_menu_object( $socialmenu );
    if( !$menu_exists){
        $menu_id = wp_create_nav_menu( $socialmenu );
    
        // Set up default BuddyPress links and add them to the menu.
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' =>  __('Twitter'),
            'menu-item-classes' => 'twitter',
            'menu-item-url' => 'https://twitter.com/wordpress', 
            'menu-item-status' => 'publish'));
    
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' =>  __('Facebook'),
            'menu-item-classes' => 'facebook',
            'menu-item-url' => 'https://www.facebook.com/WordPress/', 
            'menu-item-status' => 'publish'));
    
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' =>  __('Github'),
            'menu-item-classes' => 'github',
            'menu-item-url' => 'https://github.com/WordPress/', 
            'menu-item-status' => 'publish'));
    
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' =>  __('LinkedIn'),
            'menu-item-classes' => 'linkedin',
            'menu-item-url' => 'https://www.linkedin.com/company/wordpress/', 
            'menu-item-status' => 'publish'));
    
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' =>  __('Instagram'),
            'menu-item-classes' => 'instagram',
            'menu-item-url' => 'https://www.instagram.com/photomatt/', 
            'menu-item-status' => 'publish'));
    
        // Grab the theme locations and assign our newly-created menu
        if( !has_nav_menu( $socialmenulocation ) ){
            $locations = get_theme_mod('nav_menu_locations');
            $locations[$socialmenulocation] = $menu_id;
            set_theme_mod( 'nav_menu_locations', $locations );
        }
    }
}
endif;
add_action( 'after_setup_theme', 'wp_spinnr_setup' );

/**
 * Enqueue scripts and styles.
 */
function wp_spinnr_scripts() {
    // load theme defaults
    wp_enqueue_style( 'wp-spinnr-fontawesome-cdn', get_template_directory_uri() . '/inc/assets/css/fontawesome.min.css' );
	wp_enqueue_script('jquery');

    // Internet Explorer HTML5 support
    wp_enqueue_script( 'html5hiv', get_template_directory_uri().'/inc/assets/js/html5.js', array(), '3.7.0', false );
    wp_script_add_data( 'html5hiv', 'conditional', 'lt IE 9' );

    wp_enqueue_script('wp-spinnr-themejs', get_template_directory_uri() . '/inc/assets/js/theme-script.min.js', array(), '', true );
	wp_enqueue_script('wp-spinnr-skip-link-focus-fix', get_template_directory_uri() . '/inc/assets/js/skip-link-focus-fix.min.js', array(), '20151215', true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
    }
    
    if(file_exists(get_stylesheet_directory()."/spinnr.min.css")){
        wp_enqueue_style( 'wp-spinnr-custom-css', get_stylesheet_directory_uri() . '/spinnr.min.css', array(), filemtime(get_stylesheet_directory()."/spinnr.min.css"));
    }
    if(file_exists(get_stylesheet_directory()."/spinnr_custom.js")){
        wp_enqueue_script( 'wp-spinnr-custom-js', get_stylesheet_directory_uri() . '/spinnr_custom.js', array(), filemtime(get_stylesheet_directory()."/spinnr_custom.js"), true);
    }
    if(file_exists(get_stylesheet_directory()."/spinnr_custom_head.js")){
        wp_enqueue_script( 'wp-spinnr-custom-js-head', get_stylesheet_directory_uri() . '/spinnr_custom_head.js', array(), filemtime(get_stylesheet_directory()."/spinnr_custom_head.js"));
    }
    if(file_exists(get_stylesheet_directory()."/spinnr_custom_body.js")){
        wp_enqueue_script( 'wp-spinnr-custom-js-body', get_stylesheet_directory_uri() . '/spinnr_custom_body.js', array(), filemtime(get_stylesheet_directory()."/spinnr_custom_body.js"), true);
    }

    wp_enqueue_script('wp-spinnr-navbar-js', get_template_directory_uri() . '/inc/assets/js/navbar.js', array('jquery'), '', true );
    if(TBST_SPINNR_FRAMEWORK !== 'bootstrap-4'){
        wp_enqueue_style( 'wp-spinnr-navbar-css', get_template_directory_uri() . '/inc/assets/css/navbar.css' );
    }
}
add_action( 'wp_enqueue_scripts', 'wp_spinnr_scripts' );

if(file_exists(get_stylesheet_directory()."/extend_spinnr.php")){
    require get_stylesheet_directory()."/extend_spinnr.php";
}

/**
 * Load custom shortcodes
 */
require_once( trailingslashit( get_template_directory() ) . 'inc/custom-shortcodes.php' );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
require get_template_directory() . '/inc/regenerate-widgets.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Load plugin compatibility file.
 */
require get_template_directory() . '/inc/plugin-compatibility/plugin-compatibility.php';

/**
 * Load custom WordPress nav walker.
 */
if ( ! class_exists( 'wp_spinnr_navwalker' )) {
    require_once(get_template_directory() . '/inc/wp_spinnr_navwalker.php');
}

/**
 * Load custom WordPress nav walker.
 */
if ( ! class_exists( 'wp_spinnr_simple_navwalker' )) {
    require_once(get_template_directory() . '/inc/wp_spinnr_simple_navwalker.php');
}

/**
 * Add a pingback url auto-discovery header for singularly identifiable articles.
 */
function wp_spinnr_pingback_header() {
	echo '<link rel="pingback" href="', esc_url( get_bloginfo( 'pingback_url' ) ), '">';
}
add_action( 'wp_head', 'wp_spinnr_pingback_header' );

/**
 * Post password form
 */
function wp_spinnr_password_form() {
    global $post;
 
    $loginurl = site_url() . '/wp-login.php?action=postpass';
    $label = 'pwbox-' . ( ! empty( $post->ID ) ? $post->ID : rand() );
 
    ob_start();
    ?>
 
    <style>
        .center-custom { margin: 0; position: absolute; top: 50%; left: 50%; -ms-transform: translate( -50%, -50% ); transform: translate( -50%, -50% ); }
        .post-password-label { color: #fff; }
        .post-password-class { width: 100% !important; }
        .post-password-class:focus { color: #fff !important; border-color: #fff !important; }
        @media only screen and ( max-width: 600px ) {
            .center-custom {
                width: 85%;
            }
        }
    </style>
    <div class="container-custom">            
        <form action="<?php echo esc_attr( $loginurl ) ?>" method="post" class="center-custom search-form" role="search">
            <label class="post-password-label"><?php esc_attr_e( "To view this protected post, enter the password below:" ) ?></label>
            <label for="<?php echo esc_attr( $label ) ?>" class="post-password-label"><?php _e( "Password:" ) ?></label>
            <input name="post_password" id="<?php echo esc_attr( $label ) ?>" class="input post-password-class" type="text" placeholder="Enter your access code provided by your concierge" />
            <input type="submit" name="Submit" class="button" value="<?php esc_attr_e( "Access" ) ?>" />            
        </form>
    </div>
 
    <?php
    return ob_get_clean();
}
add_filter( 'the_password_form', 'wp_spinnr_password_form' );

/**
 * Custom WP REST API routes
 */
function wp_spinnr_add_rest_api_route() {
    register_rest_route( 'spinnr/v1', '/sync_assets', [
        'methods' => 'POST',
        'callback' => 'wp_spinnr_sync_assets',
        'permission_callback' => '__return_true',
    ]);
    register_rest_route( 'spinnr/v1', '/get_shortcode', [
        'methods' => 'POST',
        'callback' => 'wp_spinnr_get_shortcode',
        'permission_callback' => '__return_true',
    ]);
    register_rest_route( 'wp/v2', '/menu', [
        'methods' => 'GET',
        'callback' => 'wp_spinnr_get_menus',
        'permission_callback' => '__return_true',
    ]);
    register_rest_route( 'wp/v2', '/menu/(?P<id>\d+)', [
        'methods' => 'GET',
        'callback' => 'wp_spinnr_get_menu_items',
        'permission_callback' => '__return_true',
    ]);
    register_rest_route( 'wp/v2', '/custom_category/(?P<type>[a-z0-9-_]+)', [
        'methods' => 'GET',
        'callback' => 'wp_spinnr_get_custom_categories',
        'permission_callback' => '__return_true',
    ]);
    register_rest_route( 'wp/v2', '/custom_tags/(?P<type>[a-z0-9-_]+)', [
        'methods' => 'GET',
        'callback' => 'wp_spinnr_get_custom_tags',
        'permission_callback' => '__return_true',
    ]);
    register_rest_route( 'wp/v2', '/custom_taxonomy/(?P<type>[a-z0-9-_]+)', [
        'methods' => 'GET',
        'callback' => 'wp_spinnr_get_custom_taxonomy',
        'permission_callback' => '__return_true',
    ]);
    register_rest_route( 'wp/v2', '/custom_taxonomy_terms/(?P<type>[a-z0-9-_]+)/(?P<taxonomy>[a-z0-9-_]+)', [
        'methods' => 'GET',
        'callback' => 'wp_spinnr_get_custom_taxonomy_terms',
        'permission_callback' => '__return_true',
    ]);
    register_rest_route( 'spinnr/v2', '/wp_post_list_show_more', [
        'methods' => 'POST',
        'callback' => 'wp_post_list_show_more',
        'permission_callback' => '__return_true',
    ]);
    register_rest_field( 'post', 'raw_html', array(
        'get_callback' => function( $post_arr ) {
            $post = get_post( $post_arr['id'] );
            return $post->post_content;
        },
        'schema' => array(
            'description' => __( 'Post raw html.', 'wp-spinnr' ),
            'type'        => 'string'
        ),
    ) );
    register_rest_field( 'page', 'raw_html', array(
        'get_callback' => function( $page_arr ) {
            $page = get_post( $page_arr['id'] );
            return $page->post_content;
        },
        'schema' => array(
            'description' => __( 'Page raw html.', 'wp-spinnr' ),
            'type'        => 'string'
        ),
    ) );
    $post_types = get_post_types( array(
        'public'   => true,
        '_builtin' => false,
    ), $output='names', $operator='and' ); 
    if(is_array($post_types) && count($post_types) > 0){
        foreach ($post_types as $post_type) {
            register_rest_field( $post_type, 'raw_html', array(
                'get_callback' => function( $post_arr ) {
                    $post = get_post( $post_arr['id'] );
                    return $post->post_content;
                },
                'schema' => array(
                    'description' => __( $post_type . ' raw html.', 'wp-spinnr' ),
                    'type'        => 'string'
                ),
            ) );
            add_filter( 'rest_prepare_'.$post_type, 'post_featured_image_json', 10, 3 );
            if(function_exists('get_fields')){
                foreach ($post_types as $post_type) {
                    register_rest_field( $post_type, 'ACF', [
                            'get_callback'    => 'expose_ACF_fields',
                            'schema'          => null,
                        ]
                    );
                }
            }
        }
    }
}
add_action( 'rest_api_init', 'wp_spinnr_add_rest_api_route');

function expose_ACF_fields( $object ) {
    $ID = $object['id'];
    return get_fields($ID);
}

/*
* expose drafts to api
*/
function wp_spinnr_public_draft_rest_post_query($args)
{
    $args['post_status'] = ['publish', 'draft'];
    return $args;
}
add_filter('rest_post_query', 'wp_spinnr_public_draft_rest_post_query');

/**
 * Override REST API return to include post image url
 */
function post_featured_image_json( $data, $post, $context ) {
    $featured_image_id = $data->data['featured_media']; 
    $featured_image_url = wp_get_attachment_image_src( $featured_image_id, 'original' );
    $author_id = $data->data['author'] ?? null;  
    $author_name = get_the_author_meta('nickname', $author_id);

    if( $featured_image_url ) {
      $data->data['featured_image_url'] = $featured_image_url[0];
    }
    if( $author_name ) {
      $data->data['author_name'] = $author_name;
    }
  
    return $data;
}
add_filter( 'rest_prepare_post', 'post_featured_image_json', 10, 3 );

/**
 * Route for syncing assets from spinnr
 */
function wp_spinnr_sync_assets( WP_REST_Request $request ) {
    
    $params = $request->get_params();

    if($params['wp_key'] !== get_option('wp_api_key')){
        return new WP_Error( 'invalid_key', 'Invalid key!', array( 'status' => 404 ) );
    }

    // fetch assets from spinnr
    if(is_array($params['assets'])){
        foreach($params['assets'] as $key => $asset){
            $file_contents = file_get_contents($asset['source']);
            if(file_put_contents(get_stylesheet_directory() . $asset['file'], $file_contents)){
                $params['assets'][$key]['status'] = "success";
            } else {
                $params['assets'][$key]['status'] = "failed";
            }
        }
    }

    // generate extend_spinnr.php
    $file = fopen(get_stylesheet_directory()."/extend_spinnr.php", "w") or die("Unable to open file!");
    $text = "<?php\n";
    $text .= "function wp_spinnr_extended_enqueue_scripts(){\n";
    foreach($params['external_lib']['css'] as $key=>$css){
        $params['external_lib']['css'][$key]['added'] = true;
        $text .= "wp_enqueue_style( 'wp-spinnr-custom-css-".$key."', '".$css['href']."'); \n";
    }
    foreach($params['external_lib']['head_js'] as $key=>$head_js){
        $params['external_lib']['head_js'][$key]['added'] = true;
        $text .= "wp_enqueue_script( 'wp-spinnr-custom-head-js-".$key."', '".$head_js['src']."'); \n";
    }
    foreach($params['external_lib']['foot_js'] as $key=>$foot_js){
        $params['external_lib']['foot_js'][$key]['added'] = true;
        $text .= "wp_enqueue_script( 'wp-spinnr-custom-foot-js-".$key."', '".$foot_js['src']."', array(), null, true); \n";
    }
    $text .= "} add_action( 'wp_enqueue_scripts', 'wp_spinnr_extended_enqueue_scripts' );";
    fwrite($file, $text);
    fclose($file);

    return $params;
}

/**
 * Route for converting shortcode
 */
function wp_spinnr_get_shortcode( WP_REST_Request $request ) {
    $params = $request->get_params();

    if($params['wp_key'] !== get_option('wp_api_key')){
        return new WP_Error( 'invalid_key', 'Invalid key!', array( 'status' => 404 ) );
    }

    $output['rendered'] = do_shortcode( $params['shortcode'] );

    return $output;
}

/**
 * Route for menus
 */
if ( ! function_exists( 'wp_spinnr_get_menus' ) ) :
function wp_spinnr_get_menus() {
    return wp_get_nav_menus();
}
endif;

/**
 * Route for menu items
 */
if ( ! function_exists( 'wp_spinnr_get_menu_items' ) ) :
function wp_spinnr_get_menu_items( WP_REST_Request $request ) {
    return wp_get_nav_menu_items( $request['id'] );
}
endif;

/**
 * Route for categories - overridable
 */
if ( ! function_exists( 'wp_spinnr_get_custom_categories' ) ) :
function wp_spinnr_get_custom_categories( WP_REST_Request $request ) {
    $taxonomies = get_object_taxonomies($request['type']);
    $taxonomy_name = 'category';
    foreach($taxonomies as $t){
        if(strpos($t, 'cat') !== false) $taxonomy_name = $t;
    }
    $terms = get_terms( array(
        'taxonomy' => $taxonomy_name,
        'hide_empty' => false,
    ) );
    foreach($terms as $key => $value){
        $terms[$key]->id = $value->term_id;
    }
    return $terms;
}
endif;

/**
 * Route for tags - overridable
 */
if ( ! function_exists( 'wp_spinnr_get_custom_tags' ) ) :
    function wp_spinnr_get_custom_tags( WP_REST_Request $request ) {
        $taxonomies = get_object_taxonomies($request['type']);
        $taxonomy_name = 'post_tag';
        foreach($taxonomies as $t){
            if(strpos($t, 'tag') !== false) $taxonomy_name = $t;
        }
        $terms = get_terms( array(
            'taxonomy' => $taxonomy_name,
            'hide_empty' => false,
        ) );
        foreach($terms as $key => $value){
            $terms[$key]->id = $value->term_id;
        }
        return $terms;
    }
endif;

/**
 * Route for tags - overridable
 */
if ( ! function_exists( 'wp_spinnr_get_custom_taxonomy_terms' ) ) :
    function wp_spinnr_get_custom_taxonomy_terms( WP_REST_Request $request ) {
        $taxonomies = get_object_taxonomies($request['type']);
        $taxonomy_name = $request['taxonomy'];
        $terms = get_terms( array(
            'taxonomy' => $taxonomy_name,
            'hide_empty' => false,
        ) );
        foreach($terms as $key => $value){
            $terms[$key]->id = $value->term_id;
        }
        return $terms;
    }
endif;

/**
 * Route for taxonomy - overridable
 */
if ( ! function_exists( 'wp_spinnr_get_custom_taxonomy' ) ) :
    function wp_spinnr_get_custom_taxonomy( WP_REST_Request $request ) {
        $taxonomies = get_object_taxonomies($request['type']);
        return $taxonomies;
    }
endif;

/**
 * Route for show more - overridable
 */
if ( ! function_exists( 'wp_post_list_show_more' ) ) :
    function wp_post_list_show_more($request_data){

        $request = new WP_REST_Request( 'GET', '/wp/v2/'.$request_data['type'] );
        $per_page = (int)$request_data['query_params']['per_page'] - 1;
        $request->set_query_params($request_data['query_params']);
        $response = rest_do_request( $request );
        $server = rest_get_server();
        $data = $server->response_to_data( $response, false );
        $html = '';
        for($x = 0; $x < $per_page; $x++) {
            if(array_key_exists($x, $data)){
                $html .= '<div class="'.$request_data['column_class'].'">';
                $html .= replace_tags($request_data['content'], array_flat($data[$x]));
                $html .= '</div>';
            }
        }
        return [
            'html' => $html,
            'next' => (count($data) > $per_page) ? true : false
        ];
    }
endif;

/**
 * Function for generating link to spinnr
 */
function wp_spinnr_get_spinnr_url($post){
    return TBST_SPINNR_URL . '/wp-editor?post_type='. $post->post_type .'&id=' . $post->ID . '&key=' . get_option('wp_api_key');
}

/**
 * Add spinnr link row action to pages
 */
function wp_spinnr_page_row_actions( $actions, $post ) {
    if ( current_user_can( 'edit_pages' ) ) {
        $actions = array_merge(['edit_with_spinnr' => sprintf(
            '<a href="%1$s" target="spinnr_window">%2$s</a>',
            wp_spinnr_get_spinnr_url($post),
            __( 'Edit in spinnr.io', 'wp-spinnr' )
        )], $actions);
    }
    return $actions;
}
add_filter( 'page_row_actions', 'wp_spinnr_page_row_actions', 10, 2 );

/**
 * Add spinnr link row action to posts
 */
function wp_spinnr_post_row_actions( $actions, $post ) {
    if ( current_user_can( 'edit_posts' ) && get_post_type($post->ID) !== 'product' ) { // exclude woocommerce products
        $actions = array_merge(['edit_with_spinnr' => sprintf(
            '<a href="%1$s" target="spinnr_window">%2$s</a>',
            wp_spinnr_get_spinnr_url($post),
            __( 'Edit in spinnr.io', 'wp-spinnr' )
        )], $actions);
    }
    return $actions;
}
add_filter( 'post_row_actions', 'wp_spinnr_post_row_actions', 10, 2 );

/**
 * Add spinnr link to admin bar
 */
function wp_spinnr_admin_bar_edit_menu(){
    if ( is_singular() ) {
        if ( current_user_can( 'edit_pages' ) && current_user_can( 'edit_posts' )) {
            global $post;
            global $wp_admin_bar;
            $wp_admin_bar->add_menu( array(
                        'id' => 'edit_with_spinnr',
                        'parent' => false,
                        'title' => __( 'Edit in spinnr.io', 'wp-spinnr' ),
                        'href' => wp_spinnr_get_spinnr_url($post),
                        'meta' => array(
                            'target' => 'spinnr_window',
                        )
                ) );
        }
    }
}
add_action( 'admin_bar_menu', 'wp_spinnr_admin_bar_edit_menu', 999);

/**
 * Replace editor with edit to spinnr.io link
 */
function wp_spinnr_modify_edit_page($post_type, $post) {
    if ($post) {
        $post_types = explode(',', get_option('lock_editor'));

        if(count($post_types) > 0 && in_array($post_type, $post_types)){
            remove_post_type_support($post_type, 'editor');
            add_meta_box(
                'meta_box_link_to_spinnr',
                __( 'spinnr.io', 'spinnr' ),
                'wp_spinnr_metabox_callback',
                $post_type,
                'normal',
                'high'
            );
        }
    }
}
add_action('add_meta_boxes', 'wp_spinnr_modify_edit_page', 10, 2);

function wp_spinnr_metabox_callback( $post, $metabox ) {
    echo "<p>This is a <strong>spinnr.io</strong> post. Click the button below to edit the contents of this post in spinnr.io</p>";
    echo '<a class="button" href="'.wp_spinnr_get_spinnr_url($post).'" target="_blank">Edit in spinnr.io</a>';
}

/**
 * Disable gutenberg block editor
 */
add_filter('use_block_editor_for_post_type', 'wp_spinnr_disable_gutenberg', 10, 2);
function wp_spinnr_disable_gutenberg($current_status, $post_type)
{
    $post_types = explode(',', get_option('lock_editor'));
    if(count($post_types) > 0 && in_array($post_type, $post_types)) return false;
    return $current_status;
}

/**
 * Add Theme Settings page
 */
function wp_spinnr_settings_page(){
    ?>
	    <div class="wrap">
	        <h1>Theme Settings</h1>
            <form method="post" action="options.php">
                <?php
                    settings_fields("section");
                    do_settings_sections("theme-options");      
                    submit_button(); 
                ?>          
            </form>
		</div>
	<?php
}

/**
 * API Key field in Theme Settings page
 */
function wp_spinnr_display_wp_api_key(){
	?>
        <input type="text" class="regular-text" name="wp_api_key" id="wp_api_key" value="<?php echo get_option('wp_api_key'); ?>" />
        <p class="description">Your API Key can be found in <?php echo TBST_SPINNR_URL;?></p>
    <?php
}

/**
 * Locked editor field in Theme Settings page
 */
function wp_spinnr_display_lock_editor(){
	?>
        <input type="text" class="regular-text" name="lock_editor" id="lock_editor" value="<?php echo get_option('lock_editor', 'post,page'); ?>" />
        <p class="description">Wordpress default editor will be hidden on these post types. Use comma to separate multiple post types (eg. "post,page").</p>
    <?php
}

/**
 * Use Basic Auth field in Theme Settings page
 */
function wp_spinnr_display_basic_auth() {
	?>
        <input type="checkbox" name="use_basic_auth" id="use_basic_auth" value="yes" <?php echo get_option('use_basic_auth') == 'yes' ? 'checked="checked"' : ''; ?>/>
        <p class="description">If selected, system will use Basic Auth to WP REST API instead of JWT</p>
    <?php
}

/**
 * Register Theme Settings variables
 */
function wp_spinnr_display_theme_panel_fields() {
	add_settings_section("section", "Settings", null, "theme-options");
    add_settings_field("wp_api_key", "Spinnr API Key", "wp_spinnr_display_wp_api_key", "theme-options", "section");
    add_settings_field("lock_editor", "Spinnr Locked Post Types", "wp_spinnr_display_lock_editor", "theme-options", "section");
    add_settings_field("use_basic_auth", "Use Basic Authentication", "wp_spinnr_display_basic_auth", "theme-options", "section");
    register_setting("section", "wp_api_key");
    register_setting("section", "lock_editor");
    register_setting("section", "use_basic_auth");
}
add_action("admin_init", "wp_spinnr_display_theme_panel_fields");

/**
 * Add Theme Settings option in admin menu
 */
function wp_spinnr_add_menu_item() {
    global $submenu;
	add_theme_page('Theme Settings', 'Theme Settings', 'manage_options', 'theme-panel', 'wp_spinnr_settings_page', null, 99);
	$submenu['themes.php'][] = array('Brand Style Guide', 'manage_options', TBST_SPINNR_URL . '/brand-style-guide?api_key=' . get_option('wp_api_key'));
}
add_action('admin_menu', 'wp_spinnr_add_menu_item');

function brandguide_open_in_new_window(){
    ?>
    <script>
        jQuery(document).ready(function($) {
            $('a').each(function() {
                if($(this).html() == 'Brand Style Guide'){
                    $(this).attr('target', '_blank');
                }
            });
        });
    </script>
    <?php
    }
add_action( 'admin_footer', 'brandguide_open_in_new_window' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/theme-options.php';