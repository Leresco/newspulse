<?php get_header(); ?>
<main id="primary" class="np-container"><section class="np-single" style="text-align:center;padding:70px 0"><span class="np-kicker">404 ERROR</span><h1><?php esc_html_e( 'This page could not be found.', 'newspulse' ); ?></h1><p><?php esc_html_e( 'The page may have moved or the link may be incorrect. Search our latest stories instead.', 'newspulse' ); ?></p><?php get_search_form(); ?><p><a class="np-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to homepage', 'newspulse' ); ?></a></p></section></main>
<?php get_footer(); ?>
