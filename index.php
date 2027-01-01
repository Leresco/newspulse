<?php get_header(); ?>
<main id="primary" class="np-container np-content-layout"><div>
 <header class="np-section-heading"><h1 class="np-page-title"><?php echo is_home() ? esc_html__( 'Latest News', 'newspulse' ) : esc_html( get_bloginfo( 'name' ) ); ?></h1></header>
 <div class="np-post-grid"><?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
 <article <?php post_class( 'np-post-card' ); ?>><a class="np-post-thumb" href="<?php the_permalink(); ?>"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'newspulse-card' ); } ?></a><div class="np-post-content"><span class="np-category"><?php echo esc_html( newspulse_category_name() ); ?></span><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p><?php echo esc_html( newspulse_excerpt() ); ?></p><?php newspulse_post_meta(); ?></div></article>
 <?php endwhile; else : ?><p><?php esc_html_e( 'No articles found.', 'newspulse' ); ?></p><?php endif; ?></div>
 <div class="np-pagination"><?php the_posts_pagination(); ?></div>
 </div><?php get_sidebar(); ?></main>
<?php get_footer(); ?>
