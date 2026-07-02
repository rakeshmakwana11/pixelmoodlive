<?php
/**
 * PixelMood Theme Functions
 *
 * @package PixelMood
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'PIXELMOOD_VERSION', '1.0.0' );
define( 'PIXELMOOD_DIR', get_template_directory() );
define( 'PIXELMOOD_URI', get_template_directory_uri() );

// ── THEME SETUP ──
function pixelmood_theme_setup() {
    load_theme_textdomain( 'pixelmood', PIXELMOOD_DIR . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array(
        'height'      => 80,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ));
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'align-wide' );

    add_image_size( 'pixelmood-card', 600, 450, true );
    add_image_size( 'pixelmood-hero', 1200, 675, true );

    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'pixelmood' ),
        'footer'  => __( 'Footer Menu', 'pixelmood' ),
        'social'  => __( 'Social Links Menu', 'pixelmood' ),
    ));
}
add_action( 'after_setup_theme', 'pixelmood_theme_setup' );

// ── CUSTOM POST TYPE: PROMPTS ──
function pixelmood_register_prompt_post_type() {
    $labels = array(
        'name'               => __( 'Prompts', 'pixelmood' ),
        'singular_name'      => __( 'Prompt', 'pixelmood' ),
        'menu_name'          => __( 'Prompts', 'pixelmood' ),
        'add_new'            => __( 'Add New', 'pixelmood' ),
        'add_new_item'       => __( 'Add New Prompt', 'pixelmood' ),
        'edit_item'          => __( 'Edit Prompt', 'pixelmood' ),
        'view_item'          => __( 'View Prompt', 'pixelmood' ),
        'all_items'          => __( 'All Prompts', 'pixelmood' ),
        'search_items'       => __( 'Search Prompts', 'pixelmood' ),
        'not_found'          => __( 'No prompts found.', 'pixelmood' ),
        'not_found_in_trash' => __( 'No prompts found in Trash.', 'pixelmood' ),
    );

    register_post_type( 'prompt', array(
        'labels'             => $labels,
        'public'             => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'show_in_nav_menus'  => true,
        'show_in_rest'       => true,
		'rest_base' => 'prompts',
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'prompts', 'with_front' => false ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 6,
        'menu_icon'          => 'dashicons-format-image',
        'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
    ));
}
add_action( 'init', 'pixelmood_register_prompt_post_type' );

// ── PROMPT TAXONOMIES ──
function pixelmood_register_prompt_taxonomies() {
    register_taxonomy( 'prompt_category', 'prompt', array(
        'labels'            => array(
            'name'          => __( 'Categories', 'pixelmood' ),
            'singular_name' => __( 'Category', 'pixelmood' ),
            'menu_name'     => __( 'Categories', 'pixelmood' ),
            'all_items'     => __( 'All Categories', 'pixelmood' ),
            'edit_item'     => __( 'Edit Category', 'pixelmood' ),
            'add_new_item'  => __( 'Add New Category', 'pixelmood' ),
        ),
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'prompt-category', 'with_front' => false, 'hierarchical' => true ),
    ));

    register_taxonomy( 'prompt_tag', 'prompt', array(
        'labels'            => array(
            'name'          => __( 'Tags', 'pixelmood' ),
            'singular_name' => __( 'Tag', 'pixelmood' ),
            'menu_name'     => __( 'Tags', 'pixelmood' ),
            'all_items'     => __( 'All Tags', 'pixelmood' ),
            'edit_item'     => __( 'Edit Tag', 'pixelmood' ),
            'add_new_item'  => __( 'Add New Tag', 'pixelmood' ),
        ),
        'hierarchical'      => false,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'prompt-tag', 'with_front' => false ),
    ));
}
add_action( 'init', 'pixelmood_register_prompt_taxonomies' );

// ── PROMPT ID META BOX ──
function pixelmood_add_prompt_id_metabox() {
    add_meta_box( 'pixelmood_prompt_id', __( 'Prompt ID', 'pixelmood' ), 'pixelmood_prompt_id_callback', 'prompt', 'side', 'high' );
}
add_action( 'add_meta_boxes', 'pixelmood_add_prompt_id_metabox' );

function pixelmood_prompt_id_callback( $post ) {
    wp_nonce_field( 'pixelmood_prompt_id_nonce', 'pixelmood_prompt_id_nonce' );
    $prompt_id = get_post_meta( $post->ID, '_pixelmood_prompt_id', true );
    if ( empty( $prompt_id ) ) $prompt_id = 'PM' . ( 1000 + $post->ID );
    ?>
    <p><label for="pixelmood_prompt_id_field"><strong><?php esc_html_e( 'Prompt ID:', 'pixelmood' ); ?></strong></label></p>
    <input type="text" id="pixelmood_prompt_id_field" name="pixelmood_prompt_id"
           value="<?php echo esc_attr( $prompt_id ); ?>" class="widefat" placeholder="PM1001"
           pattern="^PM\d+$" title="<?php esc_attr_e( 'Format: PM followed by numbers (e.g., PM1001)', 'pixelmood' ); ?>" />
    <p class="description"><?php esc_html_e( 'Unique Prompt ID (e.g., PM1001). Auto-generated if left empty.', 'pixelmood' ); ?></p>
        <?php $prompt_image = get_post_meta( $post->ID, '_pixelmood_prompt_image', true );
    ?>
    <p><label for="pixelmood_prompt_image_field"><strong><?php esc_html_e( 'Preview Image URL:', 'pixelmood' ); ?></strong></label></p>
    <input type="url" id="pixelmood_prompt_image_field" name="pixelmood_prompt_image"
           value="<?php echo esc_attr( $prompt_image ); ?>"
           class="widefat" placeholder="https://example.com/image.jpg" />
    <p class="description"><?php esc_html_e( 'Paste an image URL to show as the prompt preview card image.', 'pixelmood' ); ?></p>
    <?php
    }

function pixelmood_save_prompt_id( $post_id ) {
    if ( ! isset( $_POST['pixelmood_prompt_id_nonce'] ) ) return;
    if ( ! wp_verify_nonce( $_POST['pixelmood_prompt_id_nonce'], 'pixelmood_prompt_id_nonce' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    if ( isset( $_POST['pixelmood_prompt_id'] ) ) {
        $prompt_id = sanitize_text_field( $_POST['pixelmood_prompt_id'] );
        if ( ! empty( $prompt_id ) && preg_match( '/^PM\d+$/', $prompt_id ) ) {
            update_post_meta( $post_id, '_pixelmood_prompt_id', $prompt_id );
        } elseif ( empty( $prompt_id ) ) {
            update_post_meta( $post_id, '_pixelmood_prompt_id', 'PM' . ( 1000 + $post_id ) );
        }
    }
	    if ( isset( $_POST['pixelmood_prompt_image'] ) ) {
        $prompt_image = esc_url_raw( $_POST['pixelmood_prompt_image'] );
        update_post_meta( $post_id, '_pixelmood_prompt_image', $prompt_image );
    }
}
add_action( 'save_post', 'pixelmood_save_prompt_id' );

function pixelmood_get_prompt_id( $post_id = null ) {
    if ( ! $post_id ) $post_id = get_the_ID();
    $prompt_id = get_post_meta( $post_id, '_pixelmood_prompt_id', true );
    return ! empty( $prompt_id ) ? $prompt_id : 'PM' . ( 1000 + $post_id );
}

// ── EXTENDED SEARCH (Prompt ID, Categories, Tags) ──
function pixelmood_extend_search( $search, $wp_query ) {
    global $wpdb;
    if ( empty( $search ) || ! is_search() || ! isset( $wp_query->query_vars['s'] ) ) return $search;

    $term = $wp_query->query_vars['s'];

    $meta_search = $wpdb->prepare(
        " OR EXISTS ( SELECT 1 FROM {$wpdb->postmeta} pm WHERE pm.post_id = {$wpdb->posts}.ID AND pm.meta_key = '_pixelmood_prompt_id' AND pm.meta_value LIKE %s )",
        '%' . $wpdb->esc_like( $term ) . '%'
    );

    $tax_search = $wpdb->prepare(
        " OR EXISTS ( SELECT 1 FROM {$wpdb->term_relationships} tr INNER JOIN {$wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id INNER JOIN {$wpdb->terms} t ON tt.term_id = t.term_id WHERE tr.object_id = {$wpdb->posts}.ID AND tt.taxonomy IN ('prompt_category','prompt_tag') AND t.name LIKE %s )",
        '%' . $wpdb->esc_like( $term ) . '%'
    );

    $search = str_replace(
        "AND ({$wpdb->posts}.post_title LIKE '%" . $wpdb->esc_like( $term ) . "%')",
        "AND ( ({$wpdb->posts}.post_title LIKE '%" . $wpdb->esc_like( $term ) . "%') OR ({$wpdb->posts}.post_excerpt LIKE '%" . $wpdb->esc_like( $term ) . "%') OR ({$wpdb->posts}.post_content LIKE '%" . $wpdb->esc_like( $term ) . "%') {$meta_search} {$tax_search} )",
        $search
    );
    return $search;
}
add_filter( 'posts_search', 'pixelmood_extend_search', 10, 2 );

// ── ENQUEUE SCRIPTS & STYLES ──
function pixelmood_enqueue_assets() {
    wp_enqueue_style( 'pixelmood-fonts', 'https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@300;400;500;600;700&display=swap', array(), null );
    wp_enqueue_style( 'pixelmood-style', PIXELMOOD_URI . '/assets/css/theme.css', array( 'pixelmood-fonts' ), PIXELMOOD_VERSION );
    wp_enqueue_script( 'pixelmood-script', PIXELMOOD_URI . '/assets/js/theme.js', array(), PIXELMOOD_VERSION, true );
    wp_localize_script( 'pixelmood-script', 'pixelmoodData', array(
        'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
        'siteUrl'  => home_url(),
        'nonce'    => wp_create_nonce( 'pixelmood_nonce' ),
        'copied'   => __( 'Copied!', 'pixelmood' ),
        'copyText' => __( 'Copy Prompt', 'pixelmood' ),
    ));
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) wp_enqueue_script( 'comment-reply' );
}
add_action( 'wp_enqueue_scripts', 'pixelmood_enqueue_assets' );

// ── CUSTOMIZER CSS OUTPUT ──
function pixelmood_customizer_css() {
    $primary   = get_theme_mod( 'pixelmood_primary_color', '#FF6B01' );
    $bg        = get_theme_mod( 'pixelmood_bg_color', '#212737' );
    $text      = get_theme_mod( 'pixelmood_text_color', '#EAEDF3' );
    $surface   = get_theme_mod( 'pixelmood_surface_color', '#2A3145' );
    $muted     = get_theme_mod( 'pixelmood_muted_color', '#8B93A7' );
    $heading_f = get_theme_mod( 'pixelmood_heading_font', 'IBM Plex Mono' );
    $body_f    = get_theme_mod( 'pixelmood_body_font', 'IBM Plex Mono' );

    $sl = _pm_brightness( $surface, 20 );
    $sd = _pm_brightness( $bg, -12 );

    $css = ":root{--pm-primary:{$primary};--pm-bg:{$bg};--pm-text:{$text};--pm-surface:{$surface};--pm-surface-light:{$sl};--pm-surface-dark:{$sd};--pm-muted:{$muted};--pm-heading-font:'{$heading_f}','IBM Plex Mono',monospace;--pm-body-font:'{$body_f}','IBM Plex Mono',monospace;}";
    wp_add_inline_style( 'pixelmood-style', $css );
}
add_action( 'wp_enqueue_scripts', 'pixelmood_customizer_css', 20 );

function _pm_brightness( $hex, $steps ) {
    $hex = ltrim( $hex, '#' );
    if ( strlen( $hex ) === 3 ) $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
    $r = max( 0, min( 255, hexdec( substr( $hex, 0, 2 ) ) + $steps ) );
    $g = max( 0, min( 255, hexdec( substr( $hex, 2, 2 ) ) + $steps ) );
    $b = max( 0, min( 255, hexdec( substr( $hex, 4, 2 ) ) + $steps ) );
    return sprintf( '#%02X%02X%02X', $r, $g, $b );
}

// ── THEME CUSTOMIZER ──
function pixelmood_customize_register( $wp_customize ) {
    $wp_customize->add_setting( 'pixelmood_hero_title', array( 'default' => 'PixelMood', 'sanitize_callback' => 'sanitize_text_field' ));
    $wp_customize->add_control( 'pixelmood_hero_title', array( 'label' => __( 'Hero Title', 'pixelmood' ), 'section' => 'title_tagline', 'type' => 'text', 'priority' => 30 ));

    $wp_customize->add_section( 'pixelmood_colors', array( 'title' => __( 'Colors', 'pixelmood' ), 'priority' => 40 ));

    $colors = array(
        'primary_color' => array( '#FF6B01', __( 'Primary / Accent Color', 'pixelmood' )),
        'bg_color'      => array( '#212737', __( 'Background Color', 'pixelmood' )),
        'text_color'    => array( '#EAEDF3', __( 'Text Color', 'pixelmood' )),
        'surface_color' => array( '#2A3145', __( 'Surface / Card Color', 'pixelmood' )),
        'muted_color'   => array( '#8B93A7', __( 'Muted Text Color', 'pixelmood' )),
    );
    foreach ( $colors as $key => $d ) {
        $wp_customize->add_setting( 'pixelmood_' . $key, array( 'default' => $d[0], 'sanitize_callback' => 'sanitize_hex_color' ));
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'pixelmood_' . $key, array( 'label' => $d[1], 'section' => 'pixelmood_colors', 'settings' => 'pixelmood_' . $key )));
    }

    $wp_customize->add_section( 'pixelmood_typography', array( 'title' => __( 'Typography', 'pixelmood' ), 'priority' => 45 ));
    $fonts = array( 'IBM Plex Mono' => 'IBM Plex Mono', 'Inter' => 'Inter', 'Roboto' => 'Roboto', 'Poppins' => 'Poppins', 'Playfair Display' => 'Playfair Display', 'Space Grotesk' => 'Space Grotesk', 'DM Sans' => 'DM Sans', 'JetBrains Mono' => 'JetBrains Mono' );
    $wp_customize->add_setting( 'pixelmood_heading_font', array( 'default' => 'IBM Plex Mono', 'sanitize_callback' => 'sanitize_text_field' ));
    $wp_customize->add_control( 'pixelmood_heading_font', array( 'label' => __( 'Heading Font', 'pixelmood' ), 'section' => 'pixelmood_typography', 'type' => 'select', 'choices' => $fonts ));
    $wp_customize->add_setting( 'pixelmood_body_font', array( 'default' => 'IBM Plex Mono', 'sanitize_callback' => 'sanitize_text_field' ));
    $wp_customize->add_control( 'pixelmood_body_font', array( 'label' => __( 'Body Font', 'pixelmood' ), 'section' => 'pixelmood_typography', 'type' => 'select', 'choices' => $fonts ));

    $wp_customize->add_section( 'pixelmood_footer', array( 'title' => __( 'Footer', 'pixelmood' ), 'priority' => 100 ));
    $wp_customize->add_setting( 'pixelmood_footer_text', array( 'default' => __( 'AI Image Prompt Library — discover, copy, and create stunning AI-generated images with curated prompts.', 'pixelmood' ), 'sanitize_callback' => 'sanitize_textarea_field' ));
    $wp_customize->add_control( 'pixelmood_footer_text', array( 'label' => __( 'Footer Description', 'pixelmood' ), 'section' => 'pixelmood_footer', 'type' => 'textarea' ));
    $wp_customize->add_setting( 'pixelmood_copyright', array( 'default' => '&copy; ' . date('Y') . ' PixelMood. All rights reserved.', 'sanitize_callback' => 'wp_kses_post' ));
    $wp_customize->add_control( 'pixelmood_copyright', array( 'label' => __( 'Copyright Text', 'pixelmood' ), 'section' => 'pixelmood_footer', 'type' => 'textarea' ));
}
add_action( 'customize_register', 'pixelmood_customize_register' );

// ── WIDGETS ──
function pixelmood_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Sidebar', 'pixelmood' ),
        'id'            => 'sidebar-1',
        'description'   => __( 'Appears on prompt archive and blog pages.', 'pixelmood' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action( 'widgets_init', 'pixelmood_widgets_init' );

// ── EXCERPT ──
function pixelmood_excerpt_length( $length ) { return 25; }
add_filter( 'excerpt_length', 'pixelmood_excerpt_length', 999 );
function pixelmood_excerpt_more( $more ) { return '...'; }
add_filter( 'excerpt_more', 'pixelmood_excerpt_more' );

// ── RELATED & ADJACENT PROMPTS ──
function pixelmood_get_adjacent_prompts() {
    global $post;
    if ( 'prompt' !== get_post_type() ) return array( 'prev' => null, 'next' => null );
    return array( 'prev' => get_previous_post(), 'next' => get_next_post() );
}

function pixelmood_get_related_prompts( $count = 4 ) {
    global $post;
    if ( 'prompt' !== get_post_type() ) return array();
    $cats = wp_get_post_terms( $post->ID, 'prompt_category', array( 'fields' => 'ids' ) );
    $tags = wp_get_post_terms( $post->ID, 'prompt_tag', array( 'fields' => 'ids' ) );
    $related = get_posts( array(
        'post_type'      => 'prompt',
        'posts_per_page' => $count,
        'post__not_in'   => array( $post->ID ),
        'tax_query'      => array( 'relation' => 'OR', array( 'taxonomy' => 'prompt_category', 'field' => 'term_id', 'terms' => $cats ), array( 'taxonomy' => 'prompt_tag', 'field' => 'term_id', 'terms' => $tags )),
    ));
    if ( count( $related ) < $count ) {
        $existing = wp_list_pluck( $related, 'ID' );
        $existing[] = $post->ID;
        $fill = get_posts( array( 'post_type' => 'prompt', 'posts_per_page' => $count - count( $related ), 'post__not_in' => $existing, 'orderby' => 'date', 'order' => 'DESC' ));
        $related = array_merge( $related, $fill );
    }
    return array_slice( $related, 0, $count );
}

// ── AJAX SEARCH SUGGESTIONS ──
function pixelmood_ajax_search() {
    check_ajax_referer( 'pixelmood_nonce', 'nonce' );
    $q = sanitize_text_field( $_GET['q'] ?? '' );
    if ( strlen( $q ) < 2 ) wp_send_json( array() );
    $results = get_posts( array( 'post_type' => 'prompt', 'posts_per_page' => 6, 's' => $q ));
    $out = array();
    foreach ( $results as $r ) {
        $out[] = array( 'id' => $r->ID, 'title' => get_the_title( $r ), 'prompt_id' => pixelmood_get_prompt_id( $r->ID ), 'url' => get_permalink( $r ) );
    }
    wp_send_json( $out );
}
add_action( 'wp_ajax_pixelmood_search', 'pixelmood_ajax_search' );
add_action( 'wp_ajax_nopriv_pixelmood_search', 'pixelmood_ajax_search' );

// ── BODY CLASSES ──
function pixelmood_body_classes( $classes ) {
    if ( is_singular( 'prompt' ) ) $classes[] = 'single-prompt';
    if ( is_post_type_archive( 'prompt' ) || is_tax( 'prompt_category' ) || is_tax( 'prompt_tag' ) ) $classes[] = 'prompt-archive';
    return $classes;
}
add_filter( 'body_class', 'pixelmood_body_classes' );

// ── INCLUDE PROMPTS IN SEARCH ──
function pixelmood_include_prompts_in_search( $query ) {
    if ( $query->is_search() && ! is_admin() && $query->is_main_query() ) {
        $query->set( 'post_type', array( 'post', 'prompt' ) );
    }
}
add_action( 'pre_get_posts', 'pixelmood_include_prompts_in_search' );

// ── AUTO PROMPT ID ──
function pixelmood_auto_prompt_id( $post_id ) {
    if ( 'prompt' !== get_post_type( $post_id ) ) return;
    if ( empty( get_post_meta( $post_id, '_pixelmood_prompt_id', true ) ) ) {
        update_post_meta( $post_id, '_pixelmood_prompt_id', 'PM' . ( 1000 + $post_id ) );
    }
}
add_action( 'save_post', 'pixelmood_auto_prompt_id' );

// ── FALLBACK FOOTER MENU ──
function pixelmood_fallback_footer_menu() {
    ?>
    <ul class="pm-footer-menu">
        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'pixelmood' ); ?></a></li>
        <li><a href="<?php echo esc_url( get_post_type_archive_link( 'prompt' ) ); ?>"><?php esc_html_e( 'Prompts', 'pixelmood' ); ?></a></li>
        <li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'Blog', 'pixelmood' ); ?></a></li>
    </ul>
    <?php
}

// ── FALLBACK SOCIAL ──
function pixelmood_fallback_social() {
    ?>
    <a href="https://twitter.com" class="pm-social-link" target="_blank" rel="noopener" aria-label="Twitter"><svg fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg></a>
    <a href="https://github.com" class="pm-social-link" target="_blank" rel="noopener" aria-label="GitHub"><svg fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg></a>
    <a href="https://instagram.com" class="pm-social-link" target="_blank" rel="noopener" aria-label="Instagram"><svg fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg></a>
    <?php
}

// ── SOCIAL WALKER ──
class PixelMood_Social_Walker extends Walker_Nav_Menu {
    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $classes = empty( $item->classes ) ? array() : (array) $item->classes;
        $classes[] = 'pm-social-link';
        $cn = join( ' ', array_filter( $classes ) );
        $output .= '<a href="' . esc_url( $item->url ) . '" class="' . esc_attr( $cn ) . '"';
        if ( '_blank' === $item->target ) $output .= ' target="_blank" rel="noopener noreferrer"';
        $output .= ' aria-label="' . esc_attr( $item->title ) . '">';
        $u = strtolower( $item->url );
        if ( strpos( $u, 'twitter.com' ) !== false || strpos( $u, 'x.com' ) !== false ) {
            $output .= '<svg fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>';
        } elseif ( strpos( $u, 'github.com' ) !== false ) {
            $output .= '<svg fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>';
        } elseif ( strpos( $u, 'instagram.com' ) !== false ) {
            $output .= '<svg fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>';
        } else {
            $output .= '<svg fill="currentColor" viewBox="0 0 24 24"><path d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>';
        }
        $output .= '</a>';
    }
}


// — PROMPT ID SEARCH BY META —
function pixelmood_search_by_prompt_id( $query ) {
    if ( ! $query->is_search() || is_admin() ) return;
    $search_term = get_search_query();
    if ( ! preg_match( '/^PM\d+$/i', $search_term ) ) return;
    $matching_ids = get_posts( array(
        'post_type'   => 'prompt',
        'fields'      => 'ids',
        'numberposts' => -1,
        'meta_query'  => array(
            array(
                'key'     => '_pixelmood_prompt_id',
                'value'   => $search_term,
                'compare' => '=',
            ),
        ),
    ) );
    if ( ! empty( $matching_ids ) ) {
        $query->set( 'post__in', $matching_ids );
        $query->set( 'post_type', 'prompt' );
        $query->set( 's', '' );
    }
}
add_action( 'pre_get_posts', 'pixelmood_search_by_prompt_id' );

// — REGISTER PROMPT IMAGE META FOR REST API & GUTENBERG —
add_action( 'init', function() {
    register_post_meta( 'prompt', '_pixelmood_prompt_image', array(
        'show_in_rest'  => true,
        'single'        => true,
        'type'          => 'string',
        'auth_callback' => function() { return current_user_can( 'edit_posts' ); },
    ) );
} );