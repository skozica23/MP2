<?php
/**
 * Title: Hotel Relaxx – trzy usługi
 * Slug: hotel-relaxx/uslugi
 * Categories: featured, columns
 * Description: Pokoje, SPA i pakiety pobytowe.
 */
$hr_images = array(
 'pokoje' => esc_url( get_theme_file_uri( 'assets/images/pokoje.jpeg' ) ),
 'spa' => esc_url( get_theme_file_uri( 'assets/images/spa.jpeg' ) ),
 'pakiety' => esc_url( get_theme_file_uri( 'assets/images/pakiety.jpeg' ) ),
);
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"64px","bottom":"64px","left":"20px","right":"20px"}}},"layout":{"type":"constrained","contentSize":"1150px"}} -->
<div class="wp-block-group alignwide" style="padding-top:64px;padding-right:20px;padding-bottom:64px;padding-left:20px">
<!-- wp:heading {"level":2,"textAlign":"center"} --><h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Odkryj Hotel Relaxx', 'hotel-relaxx' ); ?></h2><!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center"><?php esc_html_e( 'Wybierz swój sposób na idealny wypoczynek.', 'hotel-relaxx' ); ?></p><!-- /wp:paragraph -->
<!-- wp:columns {"className":"hotel-relaxx-cards","style":{"spacing":{"blockGap":{"left":"24px"}}}} -->
<div class="wp-block-columns hotel-relaxx-cards">
<!-- wp:column --><div class="wp-block-column">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} --><figure class="wp-block-image size-full"><img src="<?php echo $hr_images['pokoje']; ?>" alt="Jasny pokój hotelowy z dużym łóżkiem"/></figure><!-- /wp:image -->
<!-- wp:heading {"level":3,"textAlign":"center"} --><h3 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Komfortowe pokoje', 'hotel-relaxx' ); ?></h3><!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center"><?php esc_html_e( 'Wygoda i spokojny wypoczynek.', 'hotel-relaxx' ); ?></p><!-- /wp:paragraph -->
<!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center"><a href="<?php echo esc_url( home_url( '/pokoje/' ) ); ?>"><?php esc_html_e( 'Poznaj pokoje', 'hotel-relaxx' ); ?></a></p><!-- /wp:paragraph -->
</div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} --><figure class="wp-block-image size-full"><img src="<?php echo $hr_images['spa']; ?>" alt="Strefa SPA z basenem"/></figure><!-- /wp:image -->
<!-- wp:heading {"level":3,"textAlign":"center"} --><h3 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'SPA i wellness', 'hotel-relaxx' ); ?></h3><!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center"><?php esc_html_e( 'Czas na regenerację w przyjemnej atmosferze.', 'hotel-relaxx' ); ?></p><!-- /wp:paragraph -->
<!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center"><a href="<?php echo esc_url( home_url( '/spa-i-wellness/' ) ); ?>"><?php esc_html_e( 'Odkryj SPA', 'hotel-relaxx' ); ?></a></p><!-- /wp:paragraph -->
</div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} --><figure class="wp-block-image size-full"><img src="<?php echo $hr_images['pakiety']; ?>" alt="Śniadanie w pokoju podczas wspólnego pobytu"/></figure><!-- /wp:image -->
<!-- wp:heading {"level":3,"textAlign":"center"} --><h3 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Pakiety pobytowe', 'hotel-relaxx' ); ?></h3><!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center"><?php esc_html_e( 'Romantyczny weekend lub dłuższy odpoczynek.', 'hotel-relaxx' ); ?></p><!-- /wp:paragraph -->
<!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center"><a href="<?php echo esc_url( home_url( '/pakiety-pobytowe/' ) ); ?>"><?php esc_html_e( 'Zobacz pakiety', 'hotel-relaxx' ); ?></a></p><!-- /wp:paragraph -->
</div><!-- /wp:column -->
</div><!-- /wp:columns -->
</div><!-- /wp:group -->
