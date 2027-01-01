<?php
/** Header template. @package Newspulse */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?><!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo( 'charset' ); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'newspulse' ); ?></a>
<header class="np-site-header">
 <div class="np-container np-header-inner">
  <div class="np-brand">
   <a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php bloginfo( 'name' ); ?>">
    <?php if ( has_custom_logo() ) { the_custom_logo(); } else { ?>
    <svg class="np-brand-mark" viewBox="0 0 100 55" fill="none" aria-hidden="true"><path d="M2 29h20l8-10 7 25 9-39 9 48 8-27 7 8h28" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    <?php } ?>
   </a>
   <div class="np-brand-copy">
    <?php if ( get_theme_mod( 'newspulse_site_title_display', 1 ) ) : ?><a class="np-site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a><?php endif; ?>
    <?php if ( get_theme_mod( 'newspulse_tagline_display', 1 ) && get_bloginfo( 'description' ) ) : ?><span class="np-tagline"><?php bloginfo( 'description' ); ?></span><?php endif; ?>
   </div>  </div>
  <div class="np-header-actions">
   <?php $subscribe = get_theme_mod( 'newspulse_subscribe_url', '' ); if ( $subscribe ) : ?><a class="np-subscribe" href="<?php echo esc_url( $subscribe ); ?>"><?php esc_html_e( 'Subscribe', 'newspulse' ); ?></a><?php endif; ?>
   <button class="np-icon-btn np-menu-toggle" type="button" aria-expanded="false" aria-controls="np-primary-nav" aria-label="<?php esc_attr_e( 'Toggle menu', 'newspulse' ); ?>">☰</button>
  </div>
 </div>
</header>
<div class="np-nav-bar"><div class="np-container np-nav-inner">
 <div class="np-nav-search"><?php get_search_form(); ?></div>
 <nav class="np-main-nav" id="np-primary-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'newspulse' ); ?>">
  <?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'fallback_cb' => 'wp_page_menu', 'depth' => 3 ) ); ?>
 </nav>
</div></div>
<?php if ( get_theme_mod( 'newspulse_ticker_enabled', 1 ) ) : ?>
<div class="np-ticker"><div class="np-container np-ticker-inner">
 <span class="np-trending-label"><?php esc_html_e( 'TRENDING', 'newspulse' ); ?></span>
 <?php $ticker = new WP_Query( array( 'posts_per_page' => 8, 'ignore_sticky_posts' => 1 ) ); ?>
 <div class="np-ticker-window"><div class="np-ticker-track">
  <div class="np-ticker-group">
   <?php if ( $ticker->have_posts() ) : while ( $ticker->have_posts() ) : $ticker->the_post(); ?><a class="np-trending-story" href="<?php the_permalink(); ?>"><span class="np-trending-thumb"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( "thumbnail" ); } else { ?><img src="https://images.unsplash.com/photo-1495020689067-958852a7765e?auto=format&fit=crop&w=160&q=75" alt=""><?php } ?></span><span class="np-trending-title"><?php the_title(); ?></span></a><?php endwhile; else : ?><span><?php esc_html_e( 'Your latest headlines will appear here.', 'newspulse' ); ?></span><?php endif; ?>
  </div>
  <div class="np-ticker-group" aria-hidden="true">
   <?php if ( $ticker->have_posts() ) : $ticker->rewind_posts(); while ( $ticker->have_posts() ) : $ticker->the_post(); ?><span class="np-trending-story"><span class="np-trending-thumb"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( "thumbnail" ); } else { ?><img src="https://images.unsplash.com/photo-1495020689067-958852a7765e?auto=format&fit=crop&w=160&q=75" alt=""><?php } ?></span><span class="np-trending-title"><?php the_title(); ?></span></span><?php endwhile; endif; ?>
  </div>
 </div></div><?php wp_reset_postdata(); ?><span class="np-live"><?php esc_html_e( 'LIVE NEWS', 'newspulse' ); ?></span>
</div></div>
<?php endif; ?>

<?php newspulse_breadcrumbs(); ?>
