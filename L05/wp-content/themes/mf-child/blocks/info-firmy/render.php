<?php
/**
 * Serwerowy HTML bloku Informacja o firmie.
 * Dane są demonstracyjne, nie stanowią rzeczywistego kontaktu z hotelem.
 */
$mf_firma   = get_bloginfo( 'name' );
$mf_telefon = '+48 600 000 000';
$mf_tel_url = 'tel:' . preg_replace( '/\s+/', '', $mf_telefon );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'mf-info-firmy' ) ); ?>>
    <p><strong><?php echo esc_html( $mf_firma ); ?></strong></p>
    <?php if ( ! empty( $attributes['pokazTelefon'] ) ) : ?>
        <p><?php esc_html_e( 'Telefon (przykładowy):', 'mf-child' ); ?>
            <a href="<?php echo esc_url( $mf_tel_url ); ?>"><?php echo esc_html( $mf_telefon ); ?></a>
        </p>
    <?php endif; ?>
    <p><small><?php esc_html_e( 'Dane demonstracyjne – projekt edukacyjny.', 'mf-child' ); ?></small></p>
</div>
