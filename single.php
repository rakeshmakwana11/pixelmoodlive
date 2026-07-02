<?php
get_header();
while ( have_posts() ) : the_post(); ?>
<main id="main-content" class="pm-py-12">
    <div class="pm-container-sm">
        <nav class="pm-breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'pixelmood' ); ?></a> <span class="sep">/</span> <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'Blog', 'pixelmood' ); ?></a> <span class="sep">/</span> <span><?php the_title(); ?></span></nav>
        <article class="pm-single-post">
            <?php if ( has_post_thumbnail() ) : ?><div class="pm-post-featured-image"><?php the_post_thumbnail( 'pixelmood-hero' ); ?></div><?php endif; ?>
            <div class="pm-single-meta"><?php $bcats = get_the_category(); if ( $bcats ) : ?><a href="<?php echo esc_url( get_category_link( $bcats[0] ) ); ?>" class="pm-single-category"><?php echo esc_html( $bcats[0]->name ); ?></a><?php endif; ?></div>
            <h1 class="pm-single-title"><?php the_title(); ?></h1>
            <p class="pm-single-date"><?php printf( esc_html__( 'Published on %s', 'pixelmood' ), get_the_date( 'F j, Y' ) ); ?></p>
            <div class="pm-post-content"><?php the_content(); ?></div>
            <?php $btags = get_the_tags(); if ( $btags ) : ?><div class="pm-single-tags pm-mt-8"><?php foreach ( $btags as $t ) : ?><a href="<?php echo esc_url( get_tag_link( $t ) ); ?>">#<?php echo esc_html( $t->name ); ?></a><?php endforeach; ?></div><?php endif; ?>
            <div class="pm-post-nav pm-mt-8">
                <?php $prev = get_previous_post(); if ( $prev ) : ?><a href="<?php echo esc_url( get_permalink( $prev ) ); ?>" class="pm-post-nav-link"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg><div><div class="pm-post-nav-label"><?php esc_html_e( 'Previous', 'pixelmood' ); ?></div><div class="pm-post-nav-title"><?php echo esc_html( get_the_title( $prev ) ); ?></div></div></a><?php else: ?><div></div><?php endif; ?>
                <?php $next = get_next_post(); if ( $next ) : ?><a href="<?php echo esc_url( get_permalink( $next ) ); ?>" class="pm-post-nav-link pm-post-nav-next"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg><div><div class="pm-post-nav-label"><?php esc_html_e( 'Next', 'pixelmood' ); ?></div><div class="pm-post-nav-title"><?php echo esc_html( get_the_title( $next ) ); ?></div></div></a><?php else: ?><div></div><?php endif; ?>
            </div>
            <?php if ( comments_open() || get_comments_number() ) comments_template(); ?>
        </article>
    </div>
</main>
<?php endwhile; get_footer();
