<?php
get_header();
?>
<main id="main-content" class="pm-py-12">
    <div class="pm-container">
        <div class="pm-page-header pm-pt-0">
            <h1 class="pm-page-title"><?php esc_html_e( 'Search Results', 'pixelmood' ); ?></h1>
            <div class="pm-search pm-mb-8" style="max-width:36rem;margin-left:auto;margin-right:auto;">
                <form role="search" method="get" class="pm-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <svg class="pm-search-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="search" name="s" class="pm-search-input" placeholder="<?php esc_attr_e( 'Search prompts, tags, categories or Prompt ID...', 'pixelmood' ); ?>" value="<?php echo get_search_query(); ?>" />
                </form>
                <div class="pm-search-suggestions"></div>
            </div>
        </div>
        <?php if ( get_search_query() ) : global $wp_query; ?><p class="pm-results-count"><?php printf( esc_html( _n( '%s result for', '%s results for', (int) $wp_query->found_posts, 'pixelmood' ) ), '<strong>' . number_format_i18n( $wp_query->found_posts ) . '</strong>' ); ?> <span class="highlight">"<?php echo esc_html( get_search_query() ); ?>"</span></p><?php endif; ?>
        <?php if ( have_posts() ) : ?>
            <div class="pm-grid"><?php while ( have_posts() ) : the_post();
                if ( get_post_type() === 'prompt' ) : get_template_part( 'template-parts/card', 'prompt' );
                else : ?><article class="pm-blog-card"><?php if ( has_post_thumbnail() ) : ?><a href="<?php the_permalink(); ?>" class="pm-blog-card-image"><?php the_post_thumbnail( 'medium_large' ); ?></a><?php endif; ?><div class="pm-blog-card-body"><div class="pm-blog-card-meta"><?php $bcats = get_the_category(); if ( $bcats ) : ?><span class="pm-blog-card-cat"><?php echo esc_html( $bcats[0]->name ); ?></span><?php endif; ?><span class="pm-blog-card-date"><?php echo get_the_date( 'M j, Y' ); ?></span></div><h2 class="pm-blog-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p class="pm-blog-card-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p><a href="<?php the_permalink(); ?>" class="pm-blog-read-more"><?php esc_html_e( 'Read More', 'pixelmood' ); ?> <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></a></div></article><?php endif;
            endwhile; ?></div>
            <?php the_posts_pagination( array( 'mid_size' => 2, 'prev_text' => '←', 'next_text' => '→', 'class' => 'pm-pagination' )); ?>
        <?php else : ?>
            <div class="pm-empty"><div class="pm-404-icon">🔍</div><h2 class="pm-404-title"><?php esc_html_e( 'No prompts found', 'pixelmood' ); ?></h2><p class="pm-404-text"><?php esc_html_e( "We couldn't find any prompts matching your search. Try different keywords or browse our categories.", 'pixelmood' ); ?></p><a href="<?php echo esc_url( get_post_type_archive_link( 'prompt' ) ); ?>" class="pm-btn pm-btn-primary"><?php esc_html_e( 'Browse All Prompts', 'pixelmood' ); ?></a></div>
        <?php endif; ?>
    </div>
</main>
<?php get_footer();
