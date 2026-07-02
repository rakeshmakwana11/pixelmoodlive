<footer class="pm-footer">
    <div class="pm-container">
        <div class="pm-footer-inner">
            <div class="pm-footer-brand">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="pm-footer-logo">
                    <span class="pm-footer-logo-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg></span>
                    <?php bloginfo( 'name' ); ?>
                </a>
                <p class="pm-footer-desc"><?php echo esc_html( get_theme_mod( 'pixelmood_footer_text', __( 'AI Image Prompt Library — discover, copy, and create stunning AI-generated images with curated prompts.', 'pixelmood' ) ) ); ?></p>
            </div>
            <div>
                <h4 class="pm-footer-heading"><?php esc_html_e( 'Quick Links', 'pixelmood' ); ?></h4>
                <?php
                if ( has_nav_menu( 'footer' ) ) {
                    wp_nav_menu( array( 'theme_location' => 'footer', 'menu_class' => 'pm-footer-menu', 'container' => false, 'fallback_cb' => 'pixelmood_fallback_footer_menu', 'depth' => 1 ));
                } else {
                    pixelmood_fallback_footer_menu();
                }
                ?>
            </div>
            <div>
                <h4 class="pm-footer-heading"><?php esc_html_e( 'Connect', 'pixelmood' ); ?></h4>
                <div class="pm-footer-social">
                    <?php
                    if ( has_nav_menu( 'social' ) ) {
                        wp_nav_menu( array( 'theme_location' => 'social', 'container' => false, 'fallback_cb' => 'pixelmood_fallback_social', 'depth' => 1, 'link_before' => '<span class="screen-reader-text">', 'link_after' => '</span>', 'walker' => new PixelMood_Social_Walker() ));
                    } else {
                        pixelmood_fallback_social();
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
    <div class="pm-footer-bottom">
        <div class="pm-container"><?php echo wp_kses_post( get_theme_mod( 'pixelmood_copyright', '&copy; ' . date('Y') . ' ' . get_bloginfo( 'name' ) . '. All rights reserved.' ) ); ?></div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
