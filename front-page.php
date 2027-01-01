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
<?php if ( is_active_sidebar( 'below-banner-primary' ) || ( get_theme_mod( 'newspulse_show_secondary_sidebar', 1 ) && is_active_sidebar( 'below-banner-secondary' ) ) ) : ?>
<section class="np-below-banner np-container"><div class="np-below-primary"><?php if ( is_active_sidebar( 'below-banner-primary' ) ) { dynamic_sidebar( 'below-banner-primary' ); } ?></div><?php if ( get_theme_mod( 'newspulse_show_secondary_sidebar', 1 ) && is_active_sidebar( 'below-banner-secondary' ) ) : ?><aside class="np-below-secondary"><?php dynamic_sidebar( 'below-banner-secondary' ); ?></aside><?php endif; ?></section>
<?php endif; ?>
<?php
$slider_enabled = (bool) get_theme_mod( 'newspulse_slider_enabled', 1 );
$slider_count = absint( get_theme_mod( 'newspulse_slider_count', 5 ) );
$slider_count = max( 2, min( 8, $slider_count ) );
if ( $slider_enabled ) :
    $slider_query = new WP_Query( array( 'posts_per_page' => $slider_count, 'ignore_sticky_posts' => 1 ) );
    if ( $slider_query->have_posts() ) :
?>
<section class="np-slider-section" aria-label="<?php esc_attr_e( 'Featured news slider', 'newspulse' ); ?>">
 <div class="np-container">
  <div class="np-section-heading"><h2><?php esc_html_e( 'Featured News', 'newspulse' ); ?></h2><span class="np-slider-hint"><?php esc_html_e( 'Top stories', 'newspulse' ); ?></span></div>
  <div class="np-news-slider" data-np-slider>
   <div class="np-slider-track">
    <?php $slide_index = 0; while ( $slider_query->have_posts() ) : $slider_query->the_post(); ?>
    <article class="np-slide<?php echo 0 === $slide_index ? ' is-active' : ''; ?>" aria-hidden="<?php echo 0 === $slide_index ? 'false' : 'true'; ?>">
     <a class="np-slide-image" href="<?php the_permalink(); ?>">
      <?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'newspulse-featured' ); } else { ?><img src="https://images.unsplash.com/photo-1495020689067-958852a7765e?auto=format&fit=crop&w=1100&q=85" alt="<?php esc_attr_e( 'News story', 'newspulse' ); ?>"><?php } ?>
     </a>
     <div class="np-slide-copy"><span class="np-kicker"><?php echo esc_html( newspulse_category_name() ); ?></span><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 26 ) ); ?></p><div class="np-meta"><time><?php echo esc_html( get_the_date() ); ?></time><span>•</span><span><?php echo esc_html( newspulse_reading_time() ); ?> min read</span></div><a class="np-button np-slide-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read Story', 'newspulse' ); ?></a></div>
    </article>
    <?php $slide_index++; endwhile; wp_reset_postdata(); ?>
   </div>
   <div class="np-slider-controls"><button type="button" class="np-slider-arrow np-slider-prev" aria-label="<?php esc_attr_e( 'Previous story', 'newspulse' ); ?>">&#8592;</button><div class="np-slider-dots" aria-label="<?php esc_attr_e( 'Choose a story', 'newspulse' ); ?>"></div><button type="button" class="np-slider-arrow np-slider-next" aria-label="<?php esc_attr_e( 'Next story', 'newspulse' ); ?>">&#8594;</button></div>
  </div>
 </div>
</section>
<?php endif; endif; ?>
<section class="np-section"><div class="np-container">
 <div class="np-section-heading"><h2><?php esc_html_e( 'Featured Articles', 'newspulse' ); ?></h2><a class="np-view-all" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/' ) ); ?>"><?php esc_html_e( 'View All  ›', 'newspulse' ); ?></a></div>
 <div class="np-post-grid">
 <?php if ( $featured ) : foreach ( $featured as $article ) : $cats = get_the_category( $article->ID ); ?>
 <article class="np-post-card"><a class="np-post-thumb" href="<?php echo esc_url( get_permalink( $article ) ); ?>"><?php if ( has_post_thumbnail( $article ) ) { echo get_the_post_thumbnail( $article, 'newspulse-card' ); } else { ?><img src="https://images.unsplash.com/photo-1495020689067-958852a7765e?auto=format&fit=crop&w=640&q=80" alt="<?php esc_attr_e( 'News article', 'newspulse' ); ?>"><?php } ?></a><div class="np-post-content"><span class="np-category"><?php echo esc_html( $cats ? $cats[0]->name : __( 'News', 'newspulse' ) ); ?></span><h3><a href="<?php echo esc_url( get_permalink( $article ) ); ?>"><?php echo esc_html( get_the_title( $article ) ); ?></a></h3><p><?php echo esc_html( wp_trim_words( get_the_excerpt( $article ), 24 ) ); ?></p><div class="np-meta"><time><?php echo esc_html( get_the_date( '', $article ) ); ?></time><span>•</span><span><?php echo esc_html( get_the_author_meta( 'display_name', $article->post_author ) ); ?></span><span>•</span><span><?php echo esc_html( newspulse_reading_time_for_post( $article->ID ) ); ?> min read</span></div><a class="np-card-read-more" href="<?php echo esc_url( get_permalink( $article ) ); ?>"><?php esc_html_e( 'Read More', 'newspulse' ); ?> <span aria-hidden="true">›</span></a></div></article>
 <?php endforeach; else : ?><p><?php esc_html_e( 'Publish news articles to populate this section.', 'newspulse' ); ?></p><?php endif; ?>
 </div>
</div></section>
<?php if ( is_active_sidebar( 'posts-grid-section' ) ) : ?>
<?php dynamic_sidebar( 'posts-grid-section' ); ?>
<?php endif; ?>
<?php
// Show additional recent posts below the featured stories, without repeating them.
$featured_ids = wp_list_pluck( $all, 'ID' );
$current_page = max( 1, absint( get_query_var( 'paged' ) ), absint( get_query_var( 'page' ) ) );
$recent_query = new WP_Query( array(
    'post_type'           => 'post',
    'post_status'         => 'publish',
    'posts_per_page'      => 8,
    'paged'               => $current_page,
    'post__not_in'        => $featured_ids,
    'ignore_sticky_posts' => 1,
) );
?>
<section class="np-section np-recent-section">
 <div class="np-container">
  <div class="np-section-heading"><h2><?php esc_html_e( 'Recent Posts', 'newspulse' ); ?></h2></div>
  <div class="np-post-grid">
   <?php if ( $recent_query->have_posts() ) : while ( $recent_query->have_posts() ) : $recent_query->the_post(); ?>
   <article class="np-post-card">
    <a class="np-post-thumb" href="<?php the_permalink(); ?>">
     <?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'newspulse-card' ); } else { ?><img src="https://images.unsplash.com/photo-1495020689067-958852a7765e?auto=format&fit=crop&w=640&q=80" alt="<?php esc_attr_e( 'News article', 'newspulse' ); ?>"><?php } ?>
    </a>
    <div class="np-post-content">
     <span class="np-category"><?php echo esc_html( newspulse_category_name() ); ?></span>
     <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
     <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
     <div class="np-meta"><time><?php echo esc_html( get_the_date() ); ?></time><span>•</span><span><?php echo esc_html( get_the_author() ); ?></span><span>•</span><span><?php echo esc_html( newspulse_reading_time() ); ?> min read</span></div>
     <a class="np-card-read-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read More', 'newspulse' ); ?> <span aria-hidden="true">›</span></a>
    </div>
   </article>
   <?php endwhile; ?>
  </div>
  <?php if ( $recent_query->max_num_pages > 1 ) : ?>
  <nav class="np-pagination np-home-pagination" aria-label="<?php esc_attr_e( 'Recent posts pagination', 'newspulse' ); ?>">
   <?php
   echo wp_kses_post( paginate_links( array(
       'total'     => $recent_query->max_num_pages,
       'current'   => $current_page,
       'prev_text' => __( '‹ Previous', 'newspulse' ),
       'next_text' => __( 'Next ›', 'newspulse' ),
       'type'      => 'plain',
   ) ) );
   ?>
  </nav>
  <?php endif; ?>
  <?php else : ?><p><?php esc_html_e( 'There are no more recent posts to display.', 'newspulse' ); ?></p></div><?php endif; ?>
 </div>
</section>
<?php wp_reset_postdata(); ?>
<?php
// A final discovery section showing published stories not already shown above.
$missed_excluded_ids = array_unique( array_merge( $featured_ids, wp_list_pluck( $recent_query->posts, 'ID' ) ) );
$missed_query = new WP_Query( array(
    'post_type'           => 'post',
    'post_status'         => 'publish',
    'posts_per_page'      => 6,
    'post__not_in'        => $missed_excluded_ids,
    'ignore_sticky_posts' => 1,
) );
?>
<?php if ( $missed_query->have_posts() ) : ?>
<section class="np-section np-missed-section">
 <div class="np-container">
  <div class="np-section-heading"><h2><?php esc_html_e( 'You May Have Missed', 'newspulse' ); ?></h2><span class="np-slider-hint"><?php esc_html_e( 'More stories worth reading', 'newspulse' ); ?></span></div>
  <div class="np-post-grid">
   <?php while ( $missed_query->have_posts() ) : $missed_query->the_post(); ?>
   <article class="np-post-card">
    <a class="np-post-thumb" href="<?php the_permalink(); ?>">
     <?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'newspulse-card' ); } else { ?><img src="https://images.unsplash.com/photo-1495020689067-958852a7765e?auto=format&fit=crop&w=640&q=80" alt="<?php esc_attr_e( 'News article', 'newspulse' ); ?>"><?php } ?>
    </a>
    <div class="np-post-content">
     <span class="np-category"><?php echo esc_html( newspulse_category_name() ); ?></span>
     <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
     <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
     <div class="np-meta"><time><?php echo esc_html( get_the_date() ); ?></time><span>•</span><span><?php echo esc_html( get_the_author() ); ?></span><span>•</span><span><?php echo esc_html( newspulse_reading_time() ); ?> min read</span></div>
     <a class="np-card-read-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read More', 'newspulse' ); ?> <span aria-hidden="true">›</span></a>
    </div>
   </article>
   <?php endwhile; ?>
  </div>
 </div>
</section>
<?php endif; wp_reset_postdata(); ?>
</main>
<?php get_footer(); ?>
