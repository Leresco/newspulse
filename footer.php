<?php
/** Footer template. @package Newspulse */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<footer class="np-site-footer">
 <div class="np-container">
  <div class="np-footer-grid">
   <div><?php if ( is_active_sidebar( 'footer-1' ) ) { dynamic_sidebar( 'footer-1' ); } else { ?><h3><?php bloginfo( 'name' ); ?></h3><p><?php bloginfo( 'description' ); ?></p><?php } ?></div>
   <div><?php if ( is_active_sidebar( 'footer-2' ) ) { dynamic_sidebar( 'footer-2' ); } else { ?><h3><?php esc_html_e( 'Explore', 'newspulse' ); ?></h3><?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'np-footer-links', 'depth' => 1 ) ); ?><?php } ?></div>
   <div><?php if ( is_active_sidebar( 'footer-3' ) ) { dynamic_sidebar( 'footer-3' ); } else { ?><h3><?php esc_html_e( 'Information', 'newspulse' ); ?></h3><ul class="np-footer-links"><?php foreach ( array( 'About Us' => 'about-us', 'Contact Us' => 'contact-us', 'Privacy Policy' => 'privacy-policy', 'Terms and Conditions' => 'terms-and-conditions', 'Disclaimer' => 'disclaimer' ) as $label => $slug ) : $page = get_page_by_path( $slug ); if ( $page ) : ?><li><a href="<?php echo esc_url( get_permalink( $page ) ); ?>"><?php echo esc_html( $label ); ?></a></li><?php endif; endforeach; ?></ul><?php } ?></div>
   <?php if ( is_active_sidebar( 'footer-4' ) ) : ?><div class="np-footer-extra"><?php dynamic_sidebar( 'footer-4' ); ?></div><?php endif; ?>
  </div>
  <div class="np-footer-bottom"><?php $copyright = get_theme_mod( 'newspulse_footer_text', '' ); echo esc_html( $copyright ? $copyright : sprintf( __( '© %1$s %2$s. All rights reserved.', 'newspulse' ), date_i18n( 'Y' ), get_bloginfo( 'name' ) ) ); ?> · <?php esc_html_e( 'Powered by WordPress', 'newspulse' ); ?></div>
 </div>
</footer>
<?php wp_footer(); ?></body></html>
