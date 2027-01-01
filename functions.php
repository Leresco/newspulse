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
    register_sidebar( array( 'name' => __( 'Footer Column 1', 'newspulse' ), 'id' => 'footer-1', 'before_widget' => '<div class="np-footer-widget">', 'after_widget' => '</div>', 'before_title' => '<h3>', 'after_title' => '</h3>' ) );
    register_sidebar( array( 'name' => __( 'Footer Column 2', 'newspulse' ), 'id' => 'footer-2', 'before_widget' => '<div class="np-footer-widget">', 'after_widget' => '</div>', 'before_title' => '<h3>', 'after_title' => '</h3>' ) );
    register_sidebar( array( 'name' => __( 'Footer Column 3', 'newspulse' ), 'id' => 'footer-3', 'before_widget' => '<div class="np-footer-widget">', 'after_widget' => '</div>', 'before_title' => '<h3>', 'after_title' => '</h3>' ) );
    register_sidebar( array( 'name' => __( 'Footer Column 4', 'newspulse' ), 'id' => 'footer-4', 'description' => __( 'Optional fourth footer area for extra widgets or an author profile.', 'newspulse' ), 'before_widget' => '<div class="np-footer-widget">', 'after_widget' => '</div>', 'before_title' => '<h3>', 'after_title' => '</h3>' ) );
}
add_action( 'widgets_init', 'newspulse_widgets_init' );

function newspulse_customize_register( $wp_customize ) {
    $wp_customize->add_section( 'newspulse_options', array( 'title' => __( 'Newspulse Theme Options', 'newspulse' ), 'priority' => 35 ) );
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

