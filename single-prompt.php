<?php
get_header();
while ( have_posts() ) : the_post();
    $pid  = pixelmood_get_prompt_id();
    $cats = get_the_terms( get_the_ID(), 'prompt_category' );
    $tags = get_the_terms( get_the_ID(), 'prompt_tag' );
    $adj  = pixelmood_get_adjacent_prompts();
    $rel  = pixelmood_get_related_prompts( 4 );
    // Clean prompt text — strip Gutenberg block comments & HTML tags
    $raw_content  = get_the_content();
    $clean_prompt = strip_shortcodes( wp_strip_all_tags( $raw_content ) );
    $clean_prompt = preg_replace( '/<!--.*?-->/s', '', $clean_prompt );
    $clean_prompt = trim( $clean_prompt );
    // Image
    $img = '';
    if ( has_post_thumbnail() ) {
        $img = get_the_post_thumbnail_url( get_the_ID(), 'large' );
    } else {
        $img = get_post_meta( get_the_ID(), '_pixelmood_prompt_image', true );
        if ( ! $img ) $img = get_post_meta( get_the_ID(), '_lsf_yfeatured_image', true );
    }
?>
<main id="main-content" class="pm-single-wrap">

    <!-- BREADCRUMB -->
    <div class="pm-container-sm pm-pt-8 pm-pb-2">
        <nav class="pm-breadcrumb">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'pixelmood' ); ?></a>
            <span class="pm-sep">/</span>
            <a href="<?php echo esc_url( get_post_type_archive_link( 'prompt' ) ); ?>"><?php esc_html_e( 'Prompts', 'pixelmood' ); ?></a>
            <span class="pm-sep">/</span>
            <span><?php the_title(); ?></span>
        </nav>
    </div>

    <!-- HERO SECTION with image -->
    <div class="pm-single-hero">
        <?php if ( $img ) : ?>
        <div class="pm-single-image-wrap">
            <img src="<?php echo esc_url( $img ); ?>" alt="<?php the_title_attribute(); ?>" class="pm-single-image" loading="eager" />
            <div class="pm-single-image-overlay">
                <span class="pm-pid-badge"><?php echo esc_html( $pid ); ?></span>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- MAIN CONTENT -->
    <div class="pm-container-sm pm-py-8">

        <!-- Badges row: PM ID + Categories -->
        <div class="pm-single-badges">
            <span class="pm-badge pm-badge-id"><?php echo esc_html( $pid ); ?></span>
            <?php if ( $cats && ! is_wp_error( $cats ) ) : foreach ( $cats as $cat ) : ?>
            <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>" class="pm-badge pm-badge-cat"><?php echo esc_html( $cat->name ); ?></a>
            <?php endforeach; endif; ?>
        </div>

        <h1 class="pm-single-title"><?php the_title(); ?></h1>
        <p class="pm-single-date"><?php echo esc_html( get_the_date() ); ?></p>

        <!-- PROMPT BOX -->
        <div class="pm-prompt-glass">
            <div class="pm-prompt-glass-header">
                <span class="pm-prompt-label"><?php esc_html_e( 'Prompt', 'pixelmood' ); ?></span>
                <button class="pm-copy-btn" data-copy="<?php echo esc_attr( $clean_prompt ); ?>">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/></svg>
                    <?php esc_html_e( 'Copy Prompt', 'pixelmood' ); ?>
                </button>
            </div>
            <div class="pm-prompt-text" id="pm-prompt-content"><?php echo esc_html( $clean_prompt ); ?></div>
        </div>

        <!-- TAGS -->
        <?php if ( $tags && ! is_wp_error( $tags ) ) : ?>
        <div class="pm-single-tags">
            <?php foreach ( $tags as $tag ) : ?>
            <a href="<?php echo esc_url( get_term_link( $tag ) ); ?>" class="pm-tag">#<?php echo esc_html( $tag->name ); ?></a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- PREV / NEXT -->
        <div class="pm-post-nav">
            <?php if ( $adj['prev'] ) : $prev = $adj['prev']; ?>
            <a href="<?php echo esc_url( get_permalink( $prev ) ); ?>" class="pm-post-nav-item pm-post-nav-prev">
                <div class="pm-post-nav-label">&larr; <?php esc_html_e( 'Previous', 'pixelmood' ); ?></div>
                <div class="pm-post-nav-title"><?php echo esc_html( get_the_title( $prev ) ); ?></div>
            </a>
            <?php else : ?><div></div><?php endif; ?>
            <?php if ( $adj['next'] ) : $next = $adj['next']; ?>
            <a href="<?php echo esc_url( get_permalink( $next ) ); ?>" class="pm-post-nav-item pm-post-nav-next">
                <div class="pm-post-nav-label"><?php esc_html_e( 'Next', 'pixelmood' ); ?> &rarr;</div>
                <div class="pm-post-nav-title"><?php echo esc_html( get_the_title( $next ) ); ?></div>
            </a>
            <?php else : ?><div></div><?php endif; ?>
        </div>
    </div>

    <!-- RELATED PROMPTS -->
    <?php if ( ! empty( $rel ) ) : ?>
    <section class="pm-related pm-mt-4 pm-pb-20">
        <div class="pm-container-sm">
            <h2 class="pm-section-title pm-mb-8"><?php esc_html_e( 'Related Prompts', 'pixelmood' ); ?></h2>
            <div class="pm-grid-4"><?php foreach ( $rel as $rp ) : global $post; $post = $rp; setup_postdata( $post ); get_template_part( 'template-parts/card', 'prompt' ); endforeach; wp_reset_postdata(); ?></div>
        </div>
    </section>
    <?php endif; ?>

</main>
<?php endwhile; get_footer(); ?>