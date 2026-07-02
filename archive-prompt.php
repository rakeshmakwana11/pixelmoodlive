<?php
get_header();
?>
<main id="main-content">
    <div class="pm-page-header">
        <div class="pm-container">
            <?php if ( is_tax( 'prompt_category' ) ) : ?>
                <h1 class="pm-page-title"><?php single_term_title(); ?></h1>
                <?php if ( term_description() ) echo '<p class="pm-page-description">' . term_description() . '</p>'; ?>
            <?php elseif ( is_tax( 'prompt_tag' ) ) : ?>
                <h1 class="pm-page-title">#<?php single_term_title(); ?></h1>
            <?php else : ?>
                <h1 class="pm-page-title"><?php esc_html_e( 'All Prompts', 'pixelmood' ); ?></h1>
                <p class="pm-page-description"><?php esc_html_e( 'Browse our complete collection of AI image prompts across all categories.', 'pixelmood' ); ?></p>
            <?php endif; ?>
        </div>
    </div>

    <div class="pm-container pm-archive-layout">
        <div class="pm-archive-content">
            <div class="pm-search pm-mb-8">
                <form role="search" method="get" class="pm-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <svg class="pm-search-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="search" name="s" class="pm-search-input" placeholder="<?php esc_attr_e( 'Search prompts, tags, categories or Prompt ID...', 'pixelmood' ); ?>" value="<?php echo get_search_query(); ?>" />
                </form>
                <div class="pm-search-suggestions"></div>
            </div>

            <?php $cats = get_terms( array( 'taxonomy' => 'prompt_category', 'hide_empty' => true ));
            if ( ! is_wp_error( $cats ) && ! empty( $cats ) ) :
                $ct = get_queried_object(); $cid = ( $ct && isset( $ct->term_id ) ) ? $ct->term_id : 0; ?>
                <div class="pm-categories">
                    <a href="<?php echo esc_url( get_post_type_archive_link( 'prompt' ) ); ?>" class="pm-cat-btn <?php echo ( is_post_type_archive( 'prompt' ) && ! is_tax() ) ? 'is-active' : ''; ?>"><?php esc_html_e( 'All', 'pixelmood' ); ?></a>
                    <?php foreach ( $cats as $c ) : ?><a href="<?php echo esc_url( get_term_link( $c ) ); ?>" class="pm-cat-btn <?php echo ( $cid === $c->term_id ) ? 'is-active' : ''; ?>"><?php echo esc_html( $c->name ); ?></a><?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ( have_posts() ) : global $wp_query; ?>
                <p class="pm-results-count"><?php printf( esc_html( _n( 'Showing %s prompt', 'Showing %s prompts', (int) $wp_query->found_posts, 'pixelmood' ) ), '<strong>' . number_format_i18n( $wp_query->found_posts ) . '</strong>' ); if ( is_tax() ) echo ' ' . esc_html__( 'in', 'pixelmood' ) . ' <span class="highlight">' . single_term_title( '', false ) . '</span>'; ?></p>
                <div class="pm-grid"><?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/card', 'prompt' ); endwhile; ?></div>
                <?php the_posts_pagination( array( 'mid_size' => 2, 'prev_text' => '←', 'next_text' => '→', 'class' => 'pm-pagination' )); ?>
            <?php else : ?><div class="pm-empty"><p class="pm-empty-text"><?php esc_html_e( 'No prompts found.', 'pixelmood' ); ?></p></div><?php endif; ?>
        </div>

        <aside class="pm-sidebar">
            <?php if ( is_active_sidebar( 'sidebar-1' ) ) : dynamic_sidebar( 'sidebar-1' );
            else : ?>
                <div class="widget"><h3 class="widget-title"><?php esc_html_e( 'Popular Prompts', 'pixelmood' ); ?></h3>
                    <?php $pop = new WP_Query( array( 'post_type' => 'prompt', 'posts_per_page' => 5, 'orderby' => 'date', 'order' => 'DESC' ));
                    if ( $pop->have_posts() ) : while ( $pop->have_posts() ) : $pop->the_post(); ?>
                                        <a href="<?php the_permalink(); ?>" class="pm-sidebar-prompt"><?php
                    $sid_img = get_post_meta( get_the_ID(), '_pixelmood_prompt_image', true );
                    if ( ! $sid_img ) $sid_img = get_post_meta( get_the_ID(), '_lsf_yfeatured_image', true );
                    if ( has_post_thumbnail() ) : the_post_thumbnail( 'thumbnail', array( 'loading' => 'lazy', 'style' => 'width:60px;height:45px;object-fit:cover;border-radius:0.375rem;flex-shrink:0;' ) );
                    elseif ( $sid_img ) : ?><img src="<?php echo esc_url( $sid_img ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" style="width:60px;height:45px;object-fit:cover;border-radius:0.375rem;flex-shrink:0;" /><?php
                    else : ?><div style="width:60px;height:45px;background:var(--pm-surface-light);border-radius:0.375rem;flex-shrink:0;"></div><?php
                    endif; ?><span class="pm-sidebar-prompt-title"><?php the_title(); ?></span></a>
                    <?php endwhile; wp_reset_postdata(); endif; ?>
                </div>
                <div class="widget"><h3 class="widget-title"><?php esc_html_e( 'Categories', 'pixelmood' ); ?></h3><ul>
                    <?php $wcats = get_terms( array( 'taxonomy' => 'prompt_category', 'hide_empty' => true )); if ( ! is_wp_error( $wcats ) ) foreach ( $wcats as $wc ) : ?><li><a href="<?php echo esc_url( get_term_link( $wc ) ); ?>"><?php echo esc_html( $wc->name ); ?> (<?php echo esc_html( $wc->count ); ?>)</a></li><?php endforeach; ?></ul></div>
            <?php endif; ?>
        </aside>
    </div>
</main>
<?php get_footer();
