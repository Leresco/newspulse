<?php get_header(); ?>
<main id="primary" class="np-container np-content-layout"><div>
<header class="np-section-heading"><div><span class="np-category"><?php esc_html_e( 'SEARCH', 'newspulse' ); ?></span><h1 class="np-page-title"><?php printf( esc_html__( 'Results for: %s', 'newspulse' ), esc_html( get_search_query() ) ); ?></h1><?php get_search_form(); ?></div></header>
<div class="np-post-grid np-archive-grid"><?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
<article <?php post_class( 'np-post-card' ); ?>><a class="np-post-thumb" href="<?php the_permalink(); ?>"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'newspulse-card' ); } ?></a><div class="np-post-content"><span class="np-category"><?php echo esc_html( newspulse_category_name() ); ?></span><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p><?php echo esc_html( newspulse_excerpt() ); ?></p><?php newspulse_post_meta(); ?></div></article>
<?php endwhile; else : ?><p><?php esc_html_e( 'Sorry, no articles matched your search. Try another keyword.', 'newspulse' ); ?></p><?php endif; ?></div>
<?php newspulse_load_more_button(); ?>
</div><?php if ( get_theme_mod( 'newspulse_show_sidebar', 1 ) ) { get_sidebar(); } ?></main><?php get_footer(); ?>
