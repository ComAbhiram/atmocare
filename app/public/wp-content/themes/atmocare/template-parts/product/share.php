<?php
/** Escaped, canonical product share links. @package Atmocare */
defined( 'ABSPATH' ) || exit;
global $product;
$url = rawurlencode( $product->get_permalink() );
$title = rawurlencode( $product->get_name() );
$links = array(
	'whatsapp' => array( 'https://api.whatsapp.com/send?text=' . $title . '%20' . $url, __( 'Share on WhatsApp', 'atmocare' ), 'i-whatsapp' ),
	'facebook' => array( 'https://www.facebook.com/sharer/sharer.php?u=' . $url, __( 'Share on Facebook', 'atmocare' ), 'i-facebook' ),
	'linkedin' => array( 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url, __( 'Share on LinkedIn', 'atmocare' ), 'i-linkedin' ),
	'x' => array( 'https://twitter.com/intent/tweet?text=' . $title . '&url=' . $url, __( 'Share on X', 'atmocare' ), 'i-x' ),
	'email' => array( 'mailto:?subject=' . $title . '&body=' . $url, __( 'Share by email', 'atmocare' ), 'i-mail' ),
);
?>
<div class="pd-share" data-share-menu>
	<button class="pd-share__toggle" type="button" aria-label="<?php esc_attr_e( 'Share this product', 'atmocare' ); ?>" aria-expanded="false" aria-controls="pd-share-list" data-share-toggle><?php echo atmocare_icon( 'i-share', 'icon icon--sm' ); ?></button>
	<ul class="pd-share__list" id="pd-share-list" aria-label="<?php esc_attr_e( 'Share on', 'atmocare' ); ?>">
		<?php foreach ( $links as $network => $link ) : ?>
			<li><a class="pd-share__btn" href="<?php echo esc_url( $link[0] ); ?>"<?php echo 'email' !== $network ? ' target="_blank" rel="noopener noreferrer"' : ''; ?> aria-label="<?php echo esc_attr( $link[1] ); ?>"><?php echo atmocare_icon( $link[2], 'icon icon--sm' ); ?></a></li>
		<?php endforeach; ?>
		<li><button class="pd-share__btn" type="button" data-share-copy="<?php echo esc_url( $product->get_permalink() ); ?>" data-copied="<?php esc_attr_e( 'Link copied', 'atmocare' ); ?>" data-copy-failed="<?php esc_attr_e( 'Could not copy the link. Copy it from the address bar.', 'atmocare' ); ?>" aria-label="<?php esc_attr_e( 'Copy link', 'atmocare' ); ?>"><?php echo atmocare_icon( 'i-link', 'icon icon--sm' ); ?></button></li>
	</ul>
	<span class="visually-hidden" role="status" data-share-status></span>
</div>
