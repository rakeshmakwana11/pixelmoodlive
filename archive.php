<?php
// If this is a prompt taxonomy (prompt_category or prompt_tag), use the prompt archive layout
if ( is_tax( 'prompt_category' ) || is_tax( 'prompt_tag' ) ) {
    get_template_part( 'archive', 'prompt' );
    return;
}
get_header();
?>
<main id="main-content" class="pm-py-12">
    <div class="pm-container">
        <div class="pm-page-header pm-pt-0"><h1 class="pm-page-title"><?php the_archive_title(); ?></h1><?php the_archive_description( '<p class="pm-page-description">', '</p>' ); ?></div>
        <?php if ( have_posts() ) : ?>
        <div class="pm-grid">
            <?php while ( have_posts() ) : the_post(); ?>
            <article class="pm-blog-card">
                <?php if ( has_post_thumbnail() ) : ?><a href="<?php the_permalink(); ?>" class="pm-blog-card-image"><?php the_post_thumbnail( 'medium_large' ); ?></a><?php endif; ?>
                <div class="pm-blog-card-body">
                    <h2 class="pm-blog-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <p class="pm-blog-card-excerpt"><?php echo wp_trim_words( get_the_excerpt(), 20 ); ?></p>
                    <a href="<?php the_permalink(); ?>" class="pm-btn pm-btn-primary"><?php esc_html_e( 'Read More', 'pixelmood' ); ?> &rarr;</a>
                </div>
            </article>
            <?php endwhile; ?>
        </div>
        <?php the_posts_pagination( array( 'mid_size' => 2, 'prev_text' => '&laquo;', 'next_text' => '&raquo;', 'class' => 'pm-pagination' ) ); ?>
        <?php else : ?><div class="pm-empty"><p class="pm-empty-text"><?php esc_html_e( 'No posts found.', 'pixelmood' ); ?></p></div><?php endif; ?>
    </div>
</main>
<?php get_footer(); ?>