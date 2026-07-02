<?php
// page.php — Static Page Template
// If this is the front page, render the full home layout
if ( is_front_page() ) :
    get_header();
    $pop = get_terms( array( 'taxonomy' => 'prompt_tag', 'number' => 4, 'orderby' => 'count', 'order' => 'DESC', 'hide_empty' => true ) );
    $cats = get_terms( array( 'taxonomy' => 'prompt_category', 'hide_empty' => true ) );
    $latest = new WP_Query( array( 'post_type' => 'prompt', 'posts_per_page' => 9 ) );
?>
<section class="pm-hero"><div class="pm-hero-inner"><h1 class="pm-hero-title"><?php echo esc_html( get_theme_mod( 'pixelmood_hero_title', get_bloginfo( 'name' ) ) ); ?></h1><p class="pm-hero-subtitle"><?php esc_html_e( 'Discover, copy, and create stunning AI-generated images with our curated collection of prompts.', 'pixelmood' ); ?></p><div class="pm-hero-search"><div class="pm-search pm-search-large"><svg class="pm-search-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg><form role="search" method="get" class="pm-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>"><input type="search" name="s" class="pm-search-input" placeholder="<?php esc_attr_e( 'Search prompts, tags, categories or Prompt ID...', 'pixelmood' ); ?>" value="<?php echo get_search_query(); ?>" /></form></div><div class="pm-search-suggestions"></div></div><?php if ( ! is_wp_error( $pop ) && ! empty( $pop ) ) : ?><div class="pm-hero-tags"><span><?php esc_html_e( 'Popular searches:', 'pixelmood' ); ?></span><?php foreach ( $pop as $t ) : ?><a href="<?php echo esc_url( get_term_link( $t ) ); ?>">#<?php echo esc_html( $t->name ); ?></a><?php endforeach; ?></div><?php endif; ?></div></section>
<section class="pm-pb-12"><div class="pm-container"><?php if ( ! is_wp_error( $cats ) && ! empty( $cats ) ) : ?><div class="pm-categories"><button class="pm-cat-btn is-active" data-category="all"><?php esc_html_e( 'All', 'pixelmood' ); ?></button><?php foreach ( $cats as $c ) : ?><a href="<?php echo esc_url( get_term_link( $c ) ); ?>" class="pm-cat-btn"><?php echo esc_html( $c->name ); ?></a><?php endforeach; ?></div><?php endif; ?><?php if ( $latest->have_posts() ) : ?><div class="pm-section-header"><h2 class="pm-section-title"><?php esc_html_e( 'Latest Prompts', 'pixelmood' ); ?></h2><a href="<?php echo esc_url( get_post_type_archive_link( 'prompt' ) ); ?>" class="pm-section-link"><?php esc_html_e( 'View All', 'pixelmood' ); ?></a></div><div class="pm-grid"><?php while ( $latest->have_posts() ) : $latest->the_post(); get_template_part( 'template-parts/card', 'prompt' ); endwhile; ?></div><?php endif; wp_reset_postdata(); ?></div></section>
<?php get_footer();
return;
endif;
// Normal page rendering
get_header();
while ( have_posts() ) : the_post();
?>
<main id="main-content" class="pm-py-12"><div class="pm-container-sm"><h1 class="pm-single-title"><?php the_title(); ?></h1><div class="pm-post-content"><?php the_content(); ?></div></div></main>
<?php endwhile; get_footer(); ?>