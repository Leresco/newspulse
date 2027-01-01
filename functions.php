<?php
/**
 * Newspulse theme functions.
 *
 * @package Newspulse
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function newspulse_setup() {
    load_theme_textdomain( 'newspulse', get_template_directory() . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array( 'height' => 70, 'width' => 280, 'flex-height' => true, 'flex-width' => true ) );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'editor-styles' );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_image_size( 'newspulse-featured', 900, 600, true );
    add_image_size( 'newspulse-card', 640, 360, true );
    register_nav_menus( array(
        'primary' => __( 'Primary Navigation', 'newspulse' ),
        'footer'  => __( 'Footer Navigation', 'newspulse' ),
    ) );
}
add_action( 'after_setup_theme', 'newspulse_setup' );

function newspulse_assets() {
    wp_enqueue_style( 'newspulse-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
    wp_enqueue_script( 'newspulse-script', get_template_directory_uri() . '/assets/js/theme.js', array(), wp_get_theme()->get( 'Version' ), true );
}
add_action( 'wp_enqueue_scripts', 'newspulse_assets' );

function newspulse_widgets_init() {
    register_sidebar( array( 'name' => __( 'Main Sidebar', 'newspulse' ), 'id' => 'sidebar-1', 'description' => __( 'Widgets beside article and archive content.', 'newspulse' ), 'before_widget' => '<section id="%1$s" class="np-widget widget %2$s">', 'after_widget' => '</section>', 'before_title' => '<h2 class="np-widget-title">', 'after_title' => '</h2>' ) );
    register_sidebar( array( 'name' => __( 'Below Banner Primary Widgets Area', 'newspulse' ), 'id' => 'below-banner-primary', 'description' => __( 'Main widget area directly below the homepage banner.', 'newspulse' ), 'before_widget' => '<section class="np-widget widget %2$s">', 'after_widget' => '</section>', 'before_title' => '<h2 class="np-widget-title">', 'after_title' => '</h2>' ) );
    register_sidebar( array( 'name' => __( 'Below Banner Secondary Widgets Area', 'newspulse' ), 'id' => 'below-banner-secondary', 'description' => __( 'Secondary widget area beside or below the primary area.', 'newspulse' ), 'before_widget' => '<section class="np-widget widget %2$s">', 'after_widget' => '</section>', 'before_title' => '<h2 class="np-widget-title">', 'after_title' => '</h2>' ) );
    register_sidebar( array( 'name' => __( 'Posts Grid Section', 'newspulse' ), 'id' => 'posts-grid-section', 'description' => __( 'Homepage widget area for post grid and magazine widgets.', 'newspulse' ), 'before_widget' => '<section id="%1$s" class="np-section np-home-widget widget %2$s"><div class="np-container">', 'after_widget' => '</div></section>', 'before_title' => '<div class="np-section-heading"><h2 class="np-widget-title">', 'after_title' => '</h2></div>' ) );
    register_sidebar( array( 'name' => __( 'Footer Column 1', 'newspulse' ), 'id' => 'footer-1', 'before_widget' => '<div class="np-footer-widget">', 'after_widget' => '</div>', 'before_title' => '<h3>', 'after_title' => '</h3>' ) );
    register_sidebar( array( 'name' => __( 'Footer Column 2', 'newspulse' ), 'id' => 'footer-2', 'before_widget' => '<div class="np-footer-widget">', 'after_widget' => '</div>', 'before_title' => '<h3>', 'after_title' => '</h3>' ) );
    register_sidebar( array( 'name' => __( 'Footer Column 3', 'newspulse' ), 'id' => 'footer-3', 'before_widget' => '<div class="np-footer-widget">', 'after_widget' => '</div>', 'before_title' => '<h3>', 'after_title' => '</h3>' ) );
    register_sidebar( array( 'name' => __( 'Footer Column 4', 'newspulse' ), 'id' => 'footer-4', 'description' => __( 'Optional fourth footer area for extra widgets or an author profile.', 'newspulse' ), 'before_widget' => '<div class="np-footer-widget">', 'after_widget' => '</div>', 'before_title' => '<h3>', 'after_title' => '</h3>' ) );
}
add_action( 'widgets_init', 'newspulse_widgets_init' );

function newspulse_customize_register( $wp_customize ) {
    $wp_customize->add_section( 'newspulse_options', array( 'title' => __( 'Newspulse Theme Options', 'newspulse' ), 'priority' => 35 ) );
    $wp_customize->add_section( 'newspulse_layout_options', array( 'title' => __( 'Layout Options', 'newspulse' ), 'priority' => 36 ) );
    $wp_customize->add_section( 'newspulse_typography_options', array( 'title' => __( 'Typography Options', 'newspulse' ), 'priority' => 37 ) );
    $settings = array(
        'newspulse_site_title_display' => array( 'default' => 1, 'sanitize_callback' => 'absint' ),
        'newspulse_tagline_display' => array( 'default' => 1, 'sanitize_callback' => 'absint' ),
        'newspulse_subscribe_url'   => array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ),
        'newspulse_ticker_enabled'  => array( 'default' => 1, 'sanitize_callback' => 'absint' ),
        'newspulse_footer_text'     => array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ),
        'newspulse_hero_title'      => array( 'default' => __( 'Breaking News & Timely Updates', 'newspulse' ), 'sanitize_callback' => 'sanitize_text_field' ),
        'newspulse_hero_text'       => array( 'default' => __( 'Stay informed with the latest headlines, expert analysis, and real-time updates from around the globe.', 'newspulse' ), 'sanitize_callback' => 'sanitize_textarea_field' ),
        'newspulse_featured_count'  => array( 'default' => 4, 'sanitize_callback' => 'absint' ),
        'newspulse_slider_enabled'  => array( 'default' => 1, 'sanitize_callback' => 'absint' ),
        'newspulse_slider_count'    => array( 'default' => 5, 'sanitize_callback' => 'absint' ),
        'newspulse_breadcrumbs' => array( 'default' => 1, 'sanitize_callback' => 'absint' ),
        'newspulse_container_width' => array( 'default' => 1420, 'sanitize_callback' => 'absint' ),
        'newspulse_sidebar_position' => array( 'default' => 'right', 'sanitize_callback' => 'sanitize_key' ),
        'newspulse_body_font' => array( 'default' => 'Arial, Helvetica, sans-serif', 'sanitize_callback' => 'sanitize_text_field' ),
        'newspulse_heading_font' => array( 'default' => 'Georgia, serif', 'sanitize_callback' => 'sanitize_text_field' ),
        'newspulse_base_font_size' => array( 'default' => 15, 'sanitize_callback' => 'absint' ),
        'newspulse_secondary_sidebar_position' => array( 'default' => 'right', 'sanitize_callback' => 'sanitize_key' ),
        'newspulse_show_sidebar' => array( 'default' => 1, 'sanitize_callback' => 'absint' ),
        'newspulse_show_secondary_sidebar' => array( 'default' => 1, 'sanitize_callback' => 'absint' ),
        'newspulse_loader_enabled' => array( 'default' => 1, 'sanitize_callback' => 'absint' ),
        'newspulse_loader_style' => array( 'default' => 'spinner', 'sanitize_callback' => 'sanitize_key' ),
        'newspulse_archive_layout' => array( 'default' => 'grid-3', 'sanitize_callback' => 'sanitize_key' ),
        'newspulse_archive_pagination' => array( 'default' => 'numbered', 'sanitize_callback' => 'sanitize_key' ),
    );
    foreach ( $settings as $id => $args ) { $wp_customize->add_setting( $id, $args ); }
    $controls = array(
        array( 'newspulse_site_title_display', __( 'Show site title in header', 'newspulse' ), 'checkbox' ),
        array( 'newspulse_tagline_display', __( 'Show tagline / site description in header', 'newspulse' ), 'checkbox' ),
        array( 'newspulse_subscribe_url', __( 'Subscribe button URL', 'newspulse' ), 'url' ),
        array( 'newspulse_ticker_enabled', __( 'Show breaking news ticker', 'newspulse' ), 'checkbox' ),
        array( 'newspulse_footer_text', __( 'Footer copyright text', 'newspulse' ), 'text' ),
        array( 'newspulse_hero_title', __( 'Homepage hero heading', 'newspulse' ), 'text' ),
        array( 'newspulse_hero_text', __( 'Homepage hero description', 'newspulse' ), 'textarea' ),
        array( 'newspulse_featured_count', __( 'Number of Featured Articles (2–12)', 'newspulse' ), 'number' ),
        array( 'newspulse_slider_enabled', __( 'Enable Featured News Slider', 'newspulse' ), 'checkbox' ),
        array( 'newspulse_slider_count', __( 'Slider Stories (2–8)', 'newspulse' ), 'number' ),
    );
    foreach ( $controls as $control ) {
        $control_args = array( 'label' => $control[1], 'section' => 'newspulse_options', 'type' => $control[2] );
        if ( 'newspulse_featured_count' === $control[0] ) {
            $control_args['input_attrs'] = array( 'min' => 2, 'max' => 12, 'step' => 1 );
        }
        if ( 'newspulse_slider_count' === $control[0] ) {
            $control_args['input_attrs'] = array( 'min' => 2, 'max' => 8, 'step' => 1 );
        }
        $wp_customize->add_control( $control[0], $control_args );
    }
    $wp_customize->add_control( 'newspulse_breadcrumbs', array( 'label' => __( 'Breadcrumb Option: Enable / Disable', 'newspulse' ), 'section' => 'newspulse_options', 'type' => 'checkbox' ) );
    $wp_customize->add_control( 'newspulse_container_width', array( 'label' => __( 'Content Width (1100–1600px)', 'newspulse' ), 'section' => 'newspulse_layout_options', 'type' => 'range', 'input_attrs' => array( 'min' => 1100, 'max' => 1600, 'step' => 20 ) ) );
    $wp_customize->add_control( 'newspulse_sidebar_position', array( 'label' => __( 'Sidebar Position', 'newspulse' ), 'section' => 'newspulse_layout_options', 'type' => 'select', 'choices' => array( 'right' => __( 'Right Sidebar', 'newspulse' ), 'left' => __( 'Left Sidebar', 'newspulse' ) ) ) );
    $font_choices = array( 'Arial, Helvetica, sans-serif' => 'Arial', 'Georgia, serif' => 'Georgia', 'Verdana, Geneva, sans-serif' => 'Verdana', 'Tahoma, Geneva, sans-serif' => 'Tahoma', 'Trebuchet MS, sans-serif' => 'Trebuchet MS', 'Times New Roman, serif' => 'Times New Roman' );
    $wp_customize->add_control( 'newspulse_base_font_size', array( 'label' => __( 'Base Font Size (13–19px)', 'newspulse' ), 'section' => 'newspulse_typography_options', 'type' => 'range', 'input_attrs' => array( 'min' => 13, 'max' => 19, 'step' => 1 ) ) );
    $wp_customize->add_control( 'newspulse_heading_font', array( 'label' => __( 'Choose Header Font Family', 'newspulse' ), 'section' => 'newspulse_typography_options', 'type' => 'select', 'choices' => $font_choices ) );
    $wp_customize->add_control( 'newspulse_body_font', array( 'label' => __( 'Choose Body Font Family', 'newspulse' ), 'section' => 'newspulse_typography_options', 'type' => 'select', 'choices' => $font_choices ) );
    $wp_customize->add_section( 'newspulse_sidebar_options', array( 'title' => __( 'Sidebar Options', 'newspulse' ), 'priority' => 38 ) );
    $wp_customize->add_section( 'newspulse_archive_options', array( 'title' => __( 'Archive / Blog Pages Options', 'newspulse' ), 'priority' => 39 ) );
    $wp_customize->add_section( 'newspulse_loader_options', array( 'title' => __( 'Page Loader', 'newspulse' ), 'priority' => 40 ) );
    $wp_customize->add_control( 'newspulse_secondary_sidebar_position', array( 'label' => __( 'Below Banner Secondary Sidebar Position', 'newspulse' ), 'section' => 'newspulse_sidebar_options', 'type' => 'select', 'choices' => array( 'left' => __( 'Left', 'newspulse' ), 'right' => __( 'Right', 'newspulse' ) ) ) );
    $wp_customize->add_control( 'newspulse_show_sidebar', array( 'label' => __( 'Show Main Sidebar', 'newspulse' ), 'section' => 'newspulse_sidebar_options', 'type' => 'checkbox' ) );
    $wp_customize->add_control( 'newspulse_show_secondary_sidebar', array( 'label' => __( 'Show Secondary Sidebar Widget Area', 'newspulse' ), 'section' => 'newspulse_sidebar_options', 'type' => 'checkbox' ) );
    $wp_customize->add_control( 'newspulse_archive_layout', array( 'label' => __( 'Archive / Blog Pages Styles (Layout)', 'newspulse' ), 'section' => 'newspulse_archive_options', 'type' => 'select', 'choices' => array( 'grid-2' => __( 'Two Column Grid', 'newspulse' ), 'grid-3' => __( 'Three Column Grid', 'newspulse' ), 'grid-4' => __( 'Four Column Grid', 'newspulse' ), 'list' => __( 'List Layout', 'newspulse' ) ) ) );
    $wp_customize->add_control( 'newspulse_archive_pagination', array( 'label' => __( 'Archive Pagination', 'newspulse' ), 'section' => 'newspulse_archive_options', 'type' => 'select', 'choices' => array( 'numbered' => __( 'Numbered Pagination', 'newspulse' ), 'infinite' => __( 'Infinite Loader / Load More', 'newspulse' ) ) ) );
    $wp_customize->add_control( 'newspulse_loader_enabled', array( 'label' => __( 'Enable Page Loader', 'newspulse' ), 'section' => 'newspulse_loader_options', 'type' => 'checkbox' ) );
    $wp_customize->add_control( 'newspulse_loader_style', array( 'label' => __( 'Loader Style (7 Styles)', 'newspulse' ), 'section' => 'newspulse_loader_options', 'type' => 'select', 'choices' => array( 'spinner' => '1. Classic Spinner', 'double' => '2. Double Ring', 'dots' => '3. Three Dots', 'bars' => '4. Equalizer Bars', 'pulse' => '5. Pulse', 'ripple' => '6. Ripple', 'logo' => '7. Newspulse Logo' ) ) );
}
add_action( 'customize_register', 'newspulse_customize_register' );

function newspulse_reading_time_for_post( $post_id ) {
    $content = get_post_field( 'post_content', $post_id );
    $words = str_word_count( wp_strip_all_tags( strip_shortcodes( $content ) ) );
    return max( 1, (int) ceil( $words / 220 ) );
}
function newspulse_reading_time() {
    return newspulse_reading_time_for_post( get_the_ID() );
}
function newspulse_post_meta() {
    echo '<div class="np-meta"><time datetime="' . esc_attr( get_the_date( DATE_W3C ) ) . '">' . esc_html( get_the_date() ) . '</time><span>•</span><span>' . esc_html( sprintf( __( '%s min read', 'newspulse' ), newspulse_reading_time() ) ) . '</span></div>';
}
function newspulse_category_name() {
    $cats = get_the_category();
    return ! empty( $cats ) ? $cats[0]->name : __( 'News', 'newspulse' );
}
function newspulse_excerpt( $length = 18 ) {
    return wp_trim_words( get_the_excerpt(), $length, '…' );
}


/**
 * Optional author profile widget for the footer.
 */
class Newspulse_Author_Profile_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct(
            'newspulse_author_profile',
            __( 'Newspulse: Author Profile', 'newspulse' ),
            array( 'description' => __( 'Display an author photo, name, biography and profile link.', 'newspulse' ) )
        );
    }

    public function widget( $args, $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : __( 'About the Author', 'newspulse' );
        $name = ! empty( $instance['name'] ) ? $instance['name'] : '';
        $bio = ! empty( $instance['bio'] ) ? $instance['bio'] : '';
        $image = ! empty( $instance['image'] ) ? $instance['image'] : '';
        $url = ! empty( $instance['url'] ) ? $instance['url'] : '';
        echo $args['before_widget'];
        if ( $title ) { echo $args['before_title'] . esc_html( $title ) . $args['after_title']; }
        echo '<div class="np-author-profile">';
        if ( $image ) { echo '<img class="np-author-photo" src="' . esc_url( $image ) . '" alt="' . esc_attr( $name ) . '">'; }
        if ( $name ) { echo '<h4 class="np-author-name">' . esc_html( $name ) . '</h4>'; }
        if ( $bio ) { echo '<p class="np-author-bio">' . esc_html( $bio ) . '</p>'; }
        if ( $url ) { echo '<a class="np-author-link" href="' . esc_url( $url ) . '">' . esc_html__( 'View Profile', 'newspulse' ) . '</a>'; }
        echo '</div>';
        echo $args['after_widget'];
    }

    public function form( $instance ) {
        $fields = array(
            'title' => __( 'Widget title', 'newspulse' ),
            'name'  => __( 'Author name', 'newspulse' ),
            'image' => __( 'Photo URL', 'newspulse' ),
            'bio'   => __( 'Short biography', 'newspulse' ),
            'url'   => __( 'Profile or website URL', 'newspulse' ),
        );
        foreach ( $fields as $key => $label ) {
            $value = isset( $instance[ $key ] ) ? $instance[ $key ] : '';
            echo '<p><label for="' . esc_attr( $this->get_field_id( $key ) ) . '">' . esc_html( $label ) . '</label>';
            if ( 'bio' === $key ) {
                echo '<textarea class="widefat" rows="4" id="' . esc_attr( $this->get_field_id( $key ) ) . '" name="' . esc_attr( $this->get_field_name( $key ) ) . '">' . esc_textarea( $value ) . '</textarea>';
            } else {
                echo '<input class="widefat" type="' . ( 'url' === $key || 'image' === $key ? 'url' : 'text' ) . '" id="' . esc_attr( $this->get_field_id( $key ) ) . '" name="' . esc_attr( $this->get_field_name( $key ) ) . '" value="' . esc_attr( $value ) . '">';
            }
            echo '</p>';
        }
    }

    public function update( $new_instance, $old_instance ) {
        return array(
            'title' => sanitize_text_field( $new_instance['title'] ?? '' ),
            'name'  => sanitize_text_field( $new_instance['name'] ?? '' ),
            'image' => esc_url_raw( $new_instance['image'] ?? '' ),
            'bio'   => sanitize_textarea_field( $new_instance['bio'] ?? '' ),
            'url'   => esc_url_raw( $new_instance['url'] ?? '' ),
        );
    }
}
function newspulse_register_author_profile_widget() {
    register_widget( 'Newspulse_Author_Profile_Widget' );
}
add_action( 'widgets_init', 'newspulse_register_author_profile_widget' );


/** Breadcrumb navigation. */
function newspulse_breadcrumbs() {
    if ( is_front_page() || ! get_theme_mod( 'newspulse_breadcrumbs', 1 ) ) { return; }
    echo '<nav class="np-breadcrumbs np-container" aria-label="' . esc_attr__( 'Breadcrumb', 'newspulse' ) . '">';
    echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'newspulse' ) . '</a><span aria-hidden="true">›</span>';
    if ( is_category() || is_single() ) {
        $category = get_the_category();
        if ( $category ) { echo '<a href="' . esc_url( get_category_link( $category[0]->term_id ) ) . '">' . esc_html( $category[0]->name ) . '</a><span aria-hidden="true">›</span>'; }
    } elseif ( is_search() ) { echo '<span>' . esc_html__( 'Search results', 'newspulse' ) . '</span><span aria-hidden="true">›</span>'; }
    elseif ( is_archive() ) { echo '<span>' . wp_kses_post( get_the_archive_title() ) . '</span><span aria-hidden="true">›</span>'; }
    if ( is_singular() ) { echo '<span>' . esc_html( get_the_title() ) . '</span>'; }
    elseif ( is_search() ) { echo '<strong>' . esc_html( get_search_query() ) . '</strong>'; }
    elseif ( is_404() ) { echo '<strong>' . esc_html__( 'Page not found', 'newspulse' ) . '</strong>'; }
    echo '</nav>';
}

function newspulse_customizer_css() {
    $width = max( 1100, min( 1600, absint( get_theme_mod( 'newspulse_container_width', 1420 ) ) ) );
    $body_font = get_theme_mod( 'newspulse_body_font', 'Arial, Helvetica, sans-serif' );
    $heading_font = get_theme_mod( 'newspulse_heading_font', 'Georgia, serif' );
    $font_size = max( 13, min( 19, absint( get_theme_mod( 'newspulse_base_font_size', 15 ) ) ) );
    $css = ':root{--np-container:' . $width . 'px}body{font-family:' . $body_font . ';font-size:' . $font_size . 'px} .np-hero-intro h1,.np-lead-copy h2,.np-slide-copy h3,.np-single h1,.np-page-title,.np-section-heading h2,.np-site-title,.np-main-nav a{font-family:' . $heading_font . '}';
    $layout = get_theme_mod( 'newspulse_archive_layout', 'grid-3' );
    $columns = 'grid-2' === $layout ? 2 : ( 'grid-4' === $layout ? 4 : 3 );
    $css .= '.np-archive-grid{grid-template-columns:repeat(' . $columns . ',minmax(0,1fr))}';
    if ( 'list' === $layout ) { $css .= '.np-archive-grid{grid-template-columns:1fr}.np-archive-grid .np-post-card{display:grid;grid-template-columns:minmax(180px,34%) 1fr}.np-archive-grid .np-post-thumb{height:100%;min-height:150px}.np-archive-grid .np-post-content{align-self:center}'; }
    if ( ! get_theme_mod( 'newspulse_show_sidebar', 1 ) ) { $css .= '.np-content-layout{grid-template-columns:1fr!important}.np-content-layout>.np-sidebar{display:none!important}'; }
    if ( 'left' === get_theme_mod( 'newspulse_secondary_sidebar_position', 'right' ) ) { $css .= '.np-below-banner{grid-template-columns:minmax(0,1fr) 320px}.np-below-banner .np-below-secondary{order:-1}'; }
    if ( 'left' === get_theme_mod( 'newspulse_sidebar_position', 'right' ) ) { $css .= '.np-content-layout{grid-template-columns:310px minmax(0,1fr)}.np-content-layout>.np-sidebar{grid-column:1;grid-row:1}.np-content-layout>div:first-child{grid-column:2;grid-row:1}'; }
    return $css;
}
function newspulse_enqueue_customizer_css() { wp_add_inline_style( 'newspulse-style', newspulse_customizer_css() ); }
add_action( 'wp_enqueue_scripts', 'newspulse_enqueue_customizer_css', 20 );

function newspulse_track_post_views() {
    if ( is_singular( 'post' ) && ! is_preview() ) {
        $post_id = get_queried_object_id();
        $views = absint( get_post_meta( $post_id, 'newspulse_post_views', true ) );
        update_post_meta( $post_id, 'newspulse_post_views', $views + 1 );
    }
}
add_action( 'wp', 'newspulse_track_post_views' );

/** Render the selected page loader. */
function newspulse_page_loader() {
    if ( is_admin() || ! get_theme_mod( 'newspulse_loader_enabled', 1 ) ) { return; }
    $style = sanitize_key( get_theme_mod( 'newspulse_loader_style', 'spinner' ) );
    $allowed = array( 'spinner', 'double', 'dots', 'bars', 'pulse', 'ripple', 'logo' );
    if ( ! in_array( $style, $allowed, true ) ) { $style = 'spinner'; }
    echo '<div class="np-page-loader np-loader-' . esc_attr( $style ) . '" aria-hidden="true"><div class="np-loader-mark">';
    if ( 'dots' === $style ) { echo '<i></i><i></i><i></i>'; }
    elseif ( 'bars' === $style ) { echo '<i></i><i></i><i></i><i></i>'; }
    elseif ( 'logo' === $style ) { echo '<span>NP</span>'; }
    else { echo '<i></i>'; }
    echo '</div></div>';
}
add_action( 'wp_body_open', 'newspulse_page_loader' );

/** Archive AJAX pagination endpoint. */
function newspulse_load_more_posts() {
    check_ajax_referer( 'newspulse_load_more', 'nonce' );
    $page = max( 1, absint( $_POST['page'] ?? 1 ) );
    $allowed_vars = array( 's', 'cat', 'category_name', 'tag', 'tag_id', 'author', 'year', 'monthnum', 'day', 'post_type' );
    $context = json_decode( wp_unslash( $_POST['query_vars'] ?? '{}' ), true );
    if ( ! is_array( $context ) ) { $context = array(); }
    $context = array_intersect_key( $context, array_flip( $allowed_vars ) );
    $query = new WP_Query( array_merge( $context, array( 'post_type' => 'post', 'post_status' => 'publish', 'paged' => $page, 'posts_per_page' => get_option( 'posts_per_page' ), 'ignore_sticky_posts' => 1 ) ) );
    ob_start();
    while ( $query->have_posts() ) { $query->the_post(); ?>
      <article <?php post_class( 'np-post-card' ); ?>><a class="np-post-thumb" href="<?php the_permalink(); ?>"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'newspulse-card' ); } ?></a><div class="np-post-content"><span class="np-category"><?php echo esc_html( newspulse_category_name() ); ?></span><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p><?php echo esc_html( newspulse_excerpt() ); ?></p><?php newspulse_post_meta(); ?></div></article>
    <?php }
    wp_reset_postdata();
    wp_send_json_success( array( 'html' => ob_get_clean(), 'has_more' => $page < $query->max_num_pages ) );
}
add_action( 'wp_ajax_newspulse_load_more', 'newspulse_load_more_posts' );
add_action( 'wp_ajax_nopriv_newspulse_load_more', 'newspulse_load_more_posts' );

function newspulse_load_more_button() {
    global $wp_query;
    if ( 'infinite' === get_theme_mod( 'newspulse_archive_pagination', 'numbered' ) && $wp_query->max_num_pages > 1 ) {
        $allowed_vars = array( 's', 'cat', 'category_name', 'tag', 'tag_id', 'author', 'year', 'monthnum', 'day', 'post_type' );
        $query_context = array_intersect_key( $wp_query->query_vars, array_flip( $allowed_vars ) );
        echo '<div class="np-load-more-wrap"><button class="np-load-more" type="button" data-page="2" data-query="' . esc_attr( wp_json_encode( $query_context ) ) . '">' . esc_html__( 'Load More Posts', 'newspulse' ) . '</button></div>';
    } else { echo '<div class="np-pagination">'; the_posts_pagination(); echo '</div>'; }
}

function newspulse_ajax_config() {
    wp_localize_script( 'newspulse-script', 'newspulseAjax', array( 'url' => admin_url( 'admin-ajax.php' ), 'nonce' => wp_create_nonce( 'newspulse_load_more' ) ) );
}
add_action( 'wp_enqueue_scripts', 'newspulse_ajax_config', 30 );

require_once get_template_directory() . '/inc/widgets.php';
require_once get_template_directory() . '/inc/story-submissions.php';
