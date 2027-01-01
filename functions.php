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
}
add_action( 'widgets_init', 'newspulse_widgets_init' );

function newspulse_customize_register( $wp_customize ) {
    $wp_customize->add_section( 'newspulse_options', array( 'title' => __( 'Newspulse Theme Options', 'newspulse' ), 'priority' => 35 ) );
    $wp_customize->add_setting( 'newspulse_tagline_display', array( 'default' => 1, 'sanitize_callback' => 'absint' ) );
    $wp_customize->add_control( 'newspulse_tagline_display', array( 'label' => __( 'Show site description in header', 'newspulse' ), 'section' => 'newspulse_options', 'type' => 'checkbox' ) );
    $wp_customize->add_setting( 'newspulse_subscribe_url', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_control( 'newspulse_subscribe_url', array( 'label' => __( 'Subscribe button URL', 'newspulse' ), 'section' => 'newspulse_options', 'type' => 'url' ) );
    $wp_customize->add_setting( 'newspulse_ticker_enabled', array( 'default' => 1, 'sanitize_callback' => 'absint' ) );
    $wp_customize->add_control( 'newspulse_ticker_enabled', array( 'label' => __( 'Show breaking news ticker', 'newspulse' ), 'section' => 'newspulse_options', 'type' => 'checkbox' ) );
    $wp_customize->add_setting( 'newspulse_footer_text', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'newspulse_footer_text', array( 'label' => __( 'Footer copyright text', 'newspulse' ), 'section' => 'newspulse_options', 'type' => 'text' ) );
}
add_action( 'customize_register', 'newspulse_customize_register' );

function newspulse_reading_time() {
    $content = get_post_field( 'post_content', get_the_ID() );
    $words = str_word_count( wp_strip_all_tags( strip_shortcodes( $content ) ) );
    return max( 1, (int) ceil( $words / 220 ) );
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
