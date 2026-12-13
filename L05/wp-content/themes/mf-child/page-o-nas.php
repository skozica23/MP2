<?php
/**
 * Dedykowany szablon strony o slugu o-nas.
 * Działa tylko przy aktywnym klasycznym rodzicu Twenty Twenty-One.
 */
get_header();
while ( have_posts() ) :
    the_post();
    ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class( 'mf-o-nas' ); ?>>
        <header class="entry-header alignwide">
            <h1 class="entry-title"><?php the_title(); ?></h1>
            <?php if ( has_excerpt() ) : ?>
                <p class="mf-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
            <?php endif; ?>
        </header>
        <div class="entry-content">
            <?php the_content(); ?>
            <div class="mf-note">
                <?php esc_html_e( 'Hotel Relaxx to demonstracyjna firma w projekcie edukacyjnym.', 'mf-child' ); ?>
            </div>
        </div>
    </article>
    <?php
endwhile;
get_footer();
