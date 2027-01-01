<?php
/** Front page template. @package Newspulse */
get_header();
$featured_count = absint( get_theme_mod( 'newspulse_featured_count', 4 ) );
$featured_count = max( 2, min( 12, $featured_count ) );
$posts = new WP_Query( array( 'posts_per_page' => $featured_count + 1, 'ignore_sticky_posts' => 1 ) );
$all = $posts->posts;
$lead = $all[0] ?? null;
$side = array_slice( $all, 1, 4 );
$featured = array_slice( $all, 1, $featured_count );
?>
<main id="primary">
<section class="np-hero-wrap"><div class="np-container">
 <div class="np-hero-grid">
  <div class="np-hero-intro"><h1><?php echo esc_html( get_theme_mod( 'newspulse_hero_title', __( 'Breaking News & Timely Updates', 'newspulse' ) ) ); ?></h1><div class="np-pulse-rule"></div><p><?php echo esc_html( get_theme_mod( 'newspulse_hero_text', __( 'Stay informed with the latest headlines, expert analysis, and real-time updates from around the globe.', 'newspulse' ) ) ); ?></p><a class="np-button" href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ?: home_url( '/' ) ); ?>"><?php esc_html_e( 'Read Latest News', 'newspulse' ); ?></a></div>
  <?php if ( $lead ) : setup_postdata( $lead ); ?>
  <article class="np-lead-card"><a class="np-lead-image" href="<?php echo esc_url( get_permalink( $lead ) ); ?>"><?php if ( has_post_thumbnail( $lead ) ) { echo get_the_post_thumbnail( $lead, 'large' ); } else { ?><img src="https://images.unsplash.com/photo-1519501025264-65ba15a82390?auto=format&fit=crop&w=1000&q=85" alt="<?php esc_attr_e( 'City skyline', 'newspulse' ); ?>"><?php } ?></a><div class="np-lead-copy"><span class="np-kicker"><?php esc_html_e( 'TOP STORY', 'newspulse' ); ?></span><h2><a href="<?php echo esc_url( get_permalink( $lead ) ); ?>"><?php echo esc_html( get_the_title( $lead ) ); ?></a></h2><p><?php echo esc_html( wp_trim_words( get_the_excerpt( $lead ), 23 ) ); ?></p><div class="np-meta"><time><?php echo esc_html( get_the_date( '', $lead ) ); ?></time><span>•</span><span><?php echo esc_html( newspulse_reading_time_for_post( $lead->ID ) ); ?> min read</span></div></div></article>
  <?php wp_reset_postdata(); else : ?><div class="np-lead-card"><div class="np-lead-image"><img src="https://images.unsplash.com/photo-1519501025264-65ba15a82390?auto=format&fit=crop&w=1000&q=85" alt="City skyline"></div><div class="np-lead-copy"><span class="np-kicker">TOP STORY</span><h2><?php esc_html_e( 'Your featured news story', 'newspulse' ); ?></h2><p><?php esc_html_e( 'Publish your first article and it will appear here.', 'newspulse' ); ?></p></div></div><?php endif; ?>
  <div class="np-side-stories">
   <?php if ( $side ) : foreach ( $side as $story ) : $cats = get_the_category( $story->ID ); ?>
   <article class="np-side-story"><a href="<?php echo esc_url( get_permalink( $story ) ); ?>"><?php if ( has_post_thumbnail( $story ) ) { echo get_the_post_thumbnail( $story, 'medium' ); } else { ?><img src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=500&q=80" alt="News"><?php } ?></a><div class="np-side-copy"><span class="np-category"><?php echo esc_html( $cats ? $cats[0]->name : __( 'News', 'newspulse' ) ); ?></span><h3><a href="<?php echo esc_url( get_permalink( $story ) ); ?>"><?php echo esc_html( get_the_title( $story ) ); ?></a></h3><div class="np-meta"><?php echo esc_html( human_time_diff( get_post_time( 'U', false, $story ), current_time( 'timestamp' ) ) ); ?> ago</div></div></article>
   <?php endforeach; else : for ( $i=0; $i<4; $i++ ) : ?><article class="np-side-story"><img src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=500&q=80" alt="News"><div class="np-side-copy"><span class="np-category">NEWS</span><h3><?php esc_html_e( 'Your latest headline will appear here', 'newspulse' ); ?></h3><div class="np-meta">Latest update</div></div></article><?php endfor; endif; ?>
  </div>
 </div>
 <nav class="np-category-bar" aria-label="<?php esc_attr_e( 'News categories', 'newspulse' ); ?>">
 <?php $items = array( array( 'Politics', '▤' ), array( 'Business', '▣' ), array( 'Technology', '▱' ), array( 'World', '◎' ) ); foreach ( $items as $item ) : $cat = get_category_by_slug( sanitize_title( $item[0] ) ); ?><a href="<?php echo esc_url( $cat ? get_category_link( $cat->term_id ) : home_url( '/?s=' . rawurlencode( $item[0] ) ) ); ?>"><span class="np-category-icon"><?php echo esc_html( $item[1] ); ?></span><?php echo esc_html( $item[0] ); ?></a><?php endforeach; ?>
 </nav>
</div></section>
<section class="np-section"><div class="np-container">
 <div class="np-section-heading"><h2><?php esc_html_e( 'Featured Articles', 'newspulse' ); ?></h2><a class="np-view-all" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/' ) ); ?>"><?php esc_html_e( 'View All  ›', 'newspulse' ); ?></a></div>
 <div class="np-post-grid">
 <?php if ( $featured ) : foreach ( $featured as $article ) : $cats = get_the_category( $article->ID ); ?>
 <article class="np-post-card"><a class="np-post-thumb" href="<?php echo esc_url( get_permalink( $article ) ); ?>"><?php if ( has_post_thumbnail( $article ) ) { echo get_the_post_thumbnail( $article, 'newspulse-card' ); } else { ?><img src="https://images.unsplash.com/photo-1495020689067-958852a7765e?auto=format&fit=crop&w=640&q=80" alt="<?php esc_attr_e( 'News article', 'newspulse' ); ?>"><?php } ?></a><div class="np-post-content"><h3><a href="<?php echo esc_url( get_permalink( $article ) ); ?>"><?php echo esc_html( get_the_title( $article ) ); ?></a></h3><p><?php echo esc_html( wp_trim_words( get_the_excerpt( $article ), 19 ) ); ?></p><div class="np-meta"><time><?php echo esc_html( get_the_date( '', $article ) ); ?></time><span>•</span><span><?php echo esc_html( newspulse_reading_time_for_post( $article->ID ) ); ?> min read</span></div></div></article>
 <?php endforeach; else : ?><p><?php esc_html_e( 'Publish news articles to populate this section.', 'newspulse' ); ?></p><?php endif; ?>
 </div>
</div></section>
</main>
<?php get_footer(); ?>
