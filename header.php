<?php
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="<?php echo esc_attr( get_theme_mod( 'pixelmood_bg_color', '#212737' ) ); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="pm-header">
    <div class="pm-container pm-header-inner">
        <?php if ( has_custom_logo() ) : ?>
            <div class="pm-logo"><?php the_custom_logo(); ?></div>
        <?php else : ?>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="pm-logo" aria-label="<?php bloginfo( 'name' ); ?>">
                <span class="pm-logo-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg></span>
                <?php bloginfo( 'name' ); ?>
            </a>
        <?php endif; ?>

        <nav class="pm-nav-desktop" aria-label="<?php esc_attr_e( 'Primary Menu', 'pixelmood' ); ?>">
            <?php
            if ( has_nav_menu( 'primary' ) ) {
                wp_nav_menu( array( 'theme_location' => 'primary', 'menu_class' => '', 'container' => false, 'fallback_cb' => false, 'depth' => 3 ));
            } else {
                ?>
                <ul>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'pixelmood' ); ?></a></li>
                    <li><a href="<?php echo esc_url( get_post_type_archive_link( 'prompt' ) ); ?>"><?php esc_html_e( 'Prompts', 'pixelmood' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'Blog', 'pixelmood' ); ?></a></li>
                </ul>
                <?php
            }
            ?>
        </nav>

        <button class="pm-nav-toggle" aria-expanded="false" aria-controls="mobile-menu" aria-label="<?php esc_attr_e( 'Toggle menu', 'pixelmood' ); ?>">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>

    <nav id="mobile-menu" class="pm-nav-mobile" aria-label="<?php esc_attr_e( 'Mobile Menu', 'pixelmood' ); ?>">
        <?php
        if ( has_nav_menu( 'primary' ) ) {
            wp_nav_menu( array( 'theme_location' => 'primary', 'menu_class' => '', 'container' => false, 'fallback_cb' => false, 'depth' => 2 ));
        } else {
            ?>
            <ul>
                <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'pixelmood' ); ?></a></li>
                <li><a href="<?php echo esc_url( get_post_type_archive_link( 'prompt' ) ); ?>"><?php esc_html_e( 'Prompts', 'pixelmood' ); ?></a></li>
                <li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'Blog', 'pixelmood' ); ?></a></li>
            </ul>
            <?php
        }
        ?>
    </nav>
</header>
