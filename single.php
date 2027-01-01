<?php get_header(); ?>
<main id="primary" class="np-container"><div class="np-single"><?php while ( have_posts() ) : the_post(); ?>
 <div class="np-category"><?php echo esc_html( newspulse_category_name() ); ?></div><h1><?php the_title(); ?></h1><div class="np-meta"><span><?php the_author(); ?></span><span>•</span><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time><span>•</span><span><?php echo esc_html( newspulse_reading_time() ); ?> min read</span></div>
 <?php if ( has_post_thumbnail() ) : ?><div class="np-featured-image"><?php the_post_thumbnail( 'full' ); ?></div><?php endif; ?>
 <div class="entry-content"><?php the_content(); wp_link_pages(); ?></div>
 <?php the_post_navigation(); if ( comments_open() || get_comments_number() ) { comments_template(); } ?>
 <?php endwhile; ?></div></main>
<?php get_footer(); ?>
