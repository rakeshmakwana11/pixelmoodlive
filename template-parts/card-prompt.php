<?php
$pid      = pixelmood_get_prompt_id();
$cats     = get_the_terms( get_the_ID(), 'prompt_category' );
$meta_img = get_post_meta( get_the_ID(), '_pixelmood_prompt_image', true );
if ( empty( $meta_img ) ) $meta_img = get_post_meta( get_the_ID(), '_lsf_yfeatured_image', true );
// Clean content for copy
$raw   = get_the_content();
$clean = trim( preg_replace( '/<!--.*?-->/s', '', wp_strip_all_tags( strip_shortcodes( $raw ) ) ) );
?>
<div class="pm-card-wrapper">
    <a href="<?php the_permalink(); ?>" class="pm-card">
        <div class="pm-card-image-wrap">
            <?php if ( has_post_thumbnail() ) :
                the_post_thumbnail( 'pixelmood-card', array( 'loading' => 'lazy' ) );
            elseif ( ! empty( $meta_img ) ) : ?>
                <img src="<?php echo esc_url( $meta_img ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
            <?php else : ?>
                <div class="pm-card-placeholder">PM&gt;</div>
            <?php endif; ?>
            <div class="pm-card-image-overlay">
                <span class="pm-card-prompt-id"><?php echo esc_html( $pid ); ?></span>
            </div>
        </div>
        <div class="pm-card-body">
            <h3 class="pm-card-title"><?php the_title(); ?></h3>
            <p class="pm-card-excerpt"><?php echo wp_trim_words( get_the_excerpt() ?: wp_strip_all_tags( get_the_content() ), 15, '...' ); ?></p>
            <?php if ( $cats && ! is_wp_error( $cats ) ) : ?>
            <div class="pm-card-cats">
                <?php foreach ( $cats as $cat ) : ?>
                    <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>" class="pm-badge pm-badge-cat" onclick="event.stopPropagation();"><?php echo esc_html( $cat->name ); ?></a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </a>
    <div class="pm-card-actions">
        <button class="pm-btn pm-btn-copy" data-copy="<?php echo esc_attr( $clean ); ?>" onclick="event.preventDefault();navigator.clipboard.writeText(this.dataset.copy).then(()=>{this.textContent='Copied!';setTimeout(()=>{this.innerHTML='&#128203; Copy';},1500)}).catch(()=>{});">
            &#128203; Copy
        </button>
        <a href="<?php the_permalink(); ?>" class="pm-btn pm-btn-view">View &rarr;</a>
    </div>
</div>