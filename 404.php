<?php
get_header();
?>
<main id="main-content" class="pm-404"><div class="pm-404-inner"><div class="pm-404-icon">🔍</div><h1 class="pm-404-title"><?php esc_html_e( 'Page Not Found', 'pixelmood' ); ?></h1><p class="pm-404-text"><?php esc_html_e( "The page you're looking for doesn't exist or has been moved.", 'pixelmood' ); ?></p><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="pm-btn pm-btn-primary"><?php esc_html_e( 'Go Home', 'pixelmood' ); ?></a></div></main>
<?php get_footer();
