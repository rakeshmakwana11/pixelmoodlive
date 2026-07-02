<?php
get_header();
?>
<main id="main-content" class="pm-py-12">
    <div class="pm-container">
        <?php if ( have_posts() ) : ?>
            <div class="pm-grid">
                <?php while ( have_posts() ) : the_post(); ?>
                    <?php if ( get_post_type() === 'prompt' ) : ?>
                        <?php get_template_part( 'template-parts/card', 'prompt' ); ?>
                    <?php else : ?>
                        <article class="pm-blog-card">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <a href="<?php the_permalink(); ?>" class="pm-blog-card-image"><?php the_post_thumbnail( 'medium_large' ); ?></a>
                            <?php endif; ?>
                            <div class="pm-blog-card-body">
                                <div class="pm-blog-card-meta">
                                    <?php $cats = get_the_category(); if ( $cats ) : ?>
                                        <span class="pm-blog-card-cat"><?php echo esc_html( $cats[0]->name ); ?></span>
                                    <?php endif; ?>
                                    <span class="pm-blog-card-date"><?php echo get_the_date( 'M j, Y' ); ?></span>
                                </div>
                                <h2 class="pm-blog-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                                <p class="pm-blog-card-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
                                <a href="<?php the_permalink(); ?>" class="pm-blog-read-more"><?php esc_html_e( 'Read More', 'pixelmood' ); ?> <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></a>
                            </div>
                        </article>
                    <?php endif; ?>
                <?php endwhile; ?>
            </div>
            <?php the_posts_pagination( array( 'mid_size' => 2, 'prev_text' => '←', 'next_text' => '→', 'class' => 'pm-pagination' )); ?>
        <?php else : ?>
            <div class="pm-empty"><p class="pm-empty-text"><?php esc_html_e( 'No content found.', 'pixelmood' ); ?></p></div>
        <?php endif; ?>
    </div>
</main>
<?php get_footer();
