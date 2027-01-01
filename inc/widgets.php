<?php
/**
 * Newspulse magazine widgets.
 *
 * @package Newspulse
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class Newspulse_Magazine_Widget extends WP_Widget {
    private $kind;
    private $labels = array(
        'author' => 'Author Info',
        'express' => 'Express List',
        'featured' => 'Featured Posts (Limited)',
        'grid' => 'Grid Posts',
        'latest' => 'Latest Posts',
        'list' => 'List Posts',
        'popular' => 'Most Read',
        'carousel' => 'Posts Carousel',
        'tabs' => 'Posts Tab',
        'slider' => 'Slider',
        'filter' => 'Tab Filter',
        'social' => 'Social Links',
    );

    public function __construct( $kind ) {
        $this->kind = $kind;
        parent::__construct(
            'newspulse_' . $kind . '_widget',
            'Newspulse: ' . $this->labels[ $kind ],
            array( 'description' => 'Configurable ' . strtolower( $this->labels[ $kind ] ) . ' widget for the Newspulse theme.' )
        );
    }

    public function form( $instance ) {
        $fields = array(
            'title' => array( 'Widget title', 'text', '' ),
            'count' => array( 'Number of posts (1–12)', 'number', 5 ),
            'category' => array( 'Category slug (optional)', 'text', '' ),
            'columns' => array( 'Grid columns (2–4)', 'number', 3 ),
            'author_name' => array( 'Author name', 'text', '' ),
            'author_role' => array( 'Author role / description', 'text', '' ),
            'author_bio' => array( 'Author biography', 'textarea', '' ),
            'author_photo' => array( 'Author photo URL', 'url', '' ),
            'author_url' => array( 'Author profile URL', 'url', '' ),
            'facebook' => array( 'Facebook URL', 'url', '' ),
            'x_url' => array( 'X / Twitter URL', 'url', '' ),
            'instagram' => array( 'Instagram URL', 'url', '' ),
            'youtube' => array( 'YouTube URL', 'url', '' ),
            'tiktok' => array( 'TikTok URL', 'url', '' ),
        );
        foreach ( $fields as $key => $field ) {
            if ( 'author' !== $this->kind && 0 === strpos( $key, 'author_' ) ) { continue; }
            if ( 'social' !== $this->kind && in_array( $key, array( 'facebook', 'x_url', 'instagram', 'youtube', 'tiktok' ), true ) ) { continue; }
            if ( 'author' === $this->kind && ! in_array( $key, array( 'title', 'author_name', 'author_role', 'author_bio', 'author_photo', 'author_url' ), true ) ) { continue; }
            $value = isset( $instance[ $key ] ) ? $instance[ $key ] : $field[2];
            echo '<p><label for="' . esc_attr( $this->get_field_id( $key ) ) . '">' . esc_html( $field[0] ) . '</label>';
            if ( 'textarea' === $field[1] ) {
                echo '<textarea class="widefat" rows="4" id="' . esc_attr( $this->get_field_id( $key ) ) . '" name="' . esc_attr( $this->get_field_name( $key ) ) . '">' . esc_textarea( $value ) . '</textarea>';
            } else {
                echo '<input class="widefat" type="' . esc_attr( $field[1] ) . '" id="' . esc_attr( $this->get_field_id( $key ) ) . '" name="' . esc_attr( $this->get_field_name( $key ) ) . '" value="' . esc_attr( $value ) . '">';
            }
            echo '</p>';
        }
        if ( in_array( $this->kind, array( 'tabs', 'filter' ), true ) ) {
            echo '<p class="description">The tabs use the latest posts, category posts and most-read posts automatically.</p>';
        }
    }

    public function update( $new_instance, $old_instance ) {
        $clean = array();
        foreach ( array( 'title', 'category', 'author_name', 'author_role' ) as $key ) {
            $clean[ $key ] = sanitize_text_field( $new_instance[ $key ] ?? '' );
        }
        foreach ( array( 'author_photo', 'author_url', 'facebook', 'x_url', 'instagram', 'youtube', 'tiktok' ) as $key ) {
            $clean[ $key ] = esc_url_raw( $new_instance[ $key ] ?? '' );
        }
        $clean['author_bio'] = sanitize_textarea_field( $new_instance['author_bio'] ?? '' );
        $clean['count'] = max( 1, min( 12, absint( $new_instance['count'] ?? 5 ) ) );
        $clean['columns'] = max( 2, min( 4, absint( $new_instance['columns'] ?? 3 ) ) );
        return $clean;
    }

    private function get_posts( $instance, $mode = 'date' ) {
        $args = array(
            'post_type' => 'post',
            'post_status' => 'publish',
            'posts_per_page' => ( 'featured' === $this->kind ) ? max( 1, min( 5, absint( $instance['count'] ?? 5 ) ) ) : max( 1, min( 12, absint( $instance['count'] ?? 5 ) ) ),
            'ignore_sticky_posts' => 1,
        );
        if ( ! empty( $instance['category'] ) ) { $args['category_name'] = sanitize_title( $instance['category'] ); }
        if ( 'views' === $mode ) {
            $args['meta_key'] = 'newspulse_post_views';
            $args['orderby'] = 'meta_value_num';
            $args['order'] = 'DESC';
        }
        return new WP_Query( $args );
    }

    private function render_posts( $query, $layout = 'list', $columns = 3 ) {
        if ( ! $query->have_posts() ) {
            echo '<p class="np-widget-empty">' . esc_html__( 'No posts found.', 'newspulse' ) . '</p>';
            return;
        }
        echo '<div class="np-widget-posts np-widget-' . esc_attr( $layout ) . '" style="--np-widget-columns:' . esc_attr( $columns ) . '">';
        while ( $query->have_posts() ) {
            $query->the_post();
            echo '<article class="np-widget-post">';
            if ( 'list' !== $layout || has_post_thumbnail() ) {
                echo '<a class="np-widget-thumb" href="' . esc_url( get_permalink() ) . '">';
                if ( has_post_thumbnail() ) { the_post_thumbnail( 'thumbnail' ); }
                else { echo '<span class="np-widget-placeholder"></span>'; }
                echo '</a>';
            }
            echo '<div class="np-widget-post-copy"><span class="np-category">' . esc_html( newspulse_category_name() ) . '</span>';
            echo '<h4><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h4>';
            if ( 'express' === $layout ) { echo '<p>' . esc_html( wp_trim_words( get_the_excerpt(), 12 ) ) . '</p>'; }
            echo '<span class="np-widget-date">' . esc_html( get_the_date() ) . '</span></div></article>';
        }
        echo '</div>';
        wp_reset_postdata();
    }

    public function widget( $args, $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : $this->labels[ $this->kind ];
        echo $args['before_widget'];
        if ( $title ) { echo $args['before_title'] . esc_html( $title ) . $args['after_title']; }

        if ( 'author' === $this->kind ) {
            echo '<div class="np-author-info">';
            if ( ! empty( $instance['author_photo'] ) ) { echo '<img src="' . esc_url( $instance['author_photo'] ) . '" alt="' . esc_attr( $instance['author_name'] ?? '' ) . '">'; }
            if ( ! empty( $instance['author_name'] ) ) { echo '<h3>' . esc_html( $instance['author_name'] ) . '</h3>'; }
            if ( ! empty( $instance['author_role'] ) ) { echo '<span>' . esc_html( $instance['author_role'] ) . '</span>'; }
            if ( ! empty( $instance['author_bio'] ) ) { echo '<p>' . esc_html( $instance['author_bio'] ) . '</p>'; }
            if ( ! empty( $instance['author_url'] ) ) { echo '<a class="np-widget-more" href="' . esc_url( $instance['author_url'] ) . '">' . esc_html__( 'View profile', 'newspulse' ) . '</a>'; }
            echo '</div>';
        } elseif ( 'social' === $this->kind ) {
            $networks = array( 'facebook' => 'Facebook', 'x_url' => 'X', 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'tiktok' => 'TikTok' );
            echo '<div class="np-social-links">';
            foreach ( $networks as $key => $label ) {
                if ( ! empty( $instance[ $key ] ) ) { echo '<a href="' . esc_url( $instance[ $key ] ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $label ) . '</a>'; }
            }
            echo '</div>';
        } elseif ( in_array( $this->kind, array( 'tabs', 'filter' ), true ) ) {
            $uid = 'np-widget-tabs-' . $this->number . '-' . wp_rand( 100, 9999 );
            echo '<div class="np-widget-tabs" data-np-tabs><div class="np-widget-tab-buttons" role="tablist">';
            echo '<button type="button" class="is-active" data-tab="latest">' . esc_html__( 'Latest', 'newspulse' ) . '</button><button type="button" data-tab="popular">' . esc_html__( 'Most Read', 'newspulse' ) . '</button>';
            echo '</div><div class="np-widget-tab-panel is-active" data-panel="latest">';
            $this->render_posts( $this->get_posts( $instance ), 'list' );
            echo '</div><div class="np-widget-tab-panel" data-panel="popular">';
            $this->render_posts( $this->get_posts( $instance, 'views' ), 'list' );
            echo '</div></div>';
        } else {
            $mode = 'popular' === $this->kind ? 'views' : 'date';
            $layout = 'list';
            if ( in_array( $this->kind, array( 'grid', 'featured' ), true ) ) { $layout = 'grid'; }
            if ( 'express' === $this->kind ) { $layout = 'express'; }
            if ( 'carousel' === $this->kind || 'slider' === $this->kind ) { $layout = 'carousel'; }
            $columns = absint( $instance['columns'] ?? 3 );
            if ( 'featured' === $this->kind ) { $columns = 2; }
            $query = $this->get_posts( $instance, $mode );
            $this->render_posts( $query, $layout, $columns );
        }
        echo $args['after_widget'];
    }
}

function newspulse_register_magazine_widgets() {
    $types = array( 'author', 'express', 'featured', 'grid', 'latest', 'list', 'popular', 'carousel', 'tabs', 'slider', 'filter', 'social' );
    foreach ( $types as $type ) { register_widget( new Newspulse_Magazine_Widget( $type ) ); }
}
add_action( 'widgets_init', 'newspulse_register_magazine_widgets', 20 );
