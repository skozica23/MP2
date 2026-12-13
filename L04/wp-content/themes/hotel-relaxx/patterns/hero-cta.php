<?php
/**
 * Title: Hotel Relaxx – hero i CTA
 * Slug: hotel-relaxx/hero-cta
 * Categories: featured, banner
 * Description: Nagłówek, opis i przycisk prowadzący do pokojów.
 */
?>
<!-- wp:group {"align":"full","style":{"color":{"background":"#183b34","text":"#ffffff"},"spacing":{"padding":{"top":"88px","bottom":"88px","left":"24px","right":"24px"}}},"layout":{"type":"constrained","contentSize":"1000px"}} -->
<div class="wp-block-group alignfull has-text-color has-background" style="color:#ffffff;background-color:#183b34;padding-top:88px;padding-right:24px;padding-bottom:88px;padding-left:24px">
<!-- wp:paragraph {"align":"center","style":{"color":{"text":"#e6d2a6"},"typography":{"fontSize":"13px","letterSpacing":"3px"}}} -->
<p class="has-text-align-center has-text-color" style="color:#e6d2a6;font-size:13px;letter-spacing:3px"><?php esc_html_e( 'HOTEL RELAXX · SPA & WELLNESS', 'hotel-relaxx' ); ?></p><!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"textAlign":"center","style":{"color":{"text":"#ffffff"},"typography":{"fontSize":"clamp(38px,6vw,68px)","lineHeight":"1.15"}}} -->
<h1 class="wp-block-heading has-text-align-center has-text-color" style="color:#ffffff;font-size:clamp(38px,6vw,68px);line-height:1.15"><?php esc_html_e( 'Odpoczynek, na który zasługujesz', 'hotel-relaxx' ); ?></h1><!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","style":{"color":{"text":"#f0e9dc"},"typography":{"fontSize":"19px"}}} -->
<p class="has-text-align-center has-text-color" style="color:#f0e9dc;font-size:19px"><?php esc_html_e( 'Odkryj miejsce, w którym komfort spotyka się z prawdziwym relaksem.', 'hotel-relaxx' ); ?></p><!-- /wp:paragraph -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"accent","textColor":"primary"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-primary-color has-accent-background-color has-text-color has-background wp-element-button" href="<?php echo esc_url( home_url( '/pokoje/' ) ); ?>"><?php esc_html_e( 'Poznaj nasze pokoje', 'hotel-relaxx' ); ?></a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div><!-- /wp:group -->
