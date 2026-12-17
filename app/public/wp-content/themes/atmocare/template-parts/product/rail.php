<?php
/** Shared, escaped product cards. @package Atmocare */
defined( 'ABSPATH' ) || exit;
?>
<section class="section" id="<?php echo esc_attr( $args['id'] ); ?>" aria-labelledby="<?php echo esc_attr( $args['id'] ); ?>-title">
	<div class="container">
		<div class="section-heading section-heading--center section-heading--wide">
			<?php if ( 'related' === $args['id'] ) : ?><span class="section-heading__eyebrow"><?php esc_html_e( 'You May Also Like', 'atmocare' ); ?></span><?php endif; ?>
			<h2 class="section-heading__title" id="<?php echo esc_attr( $args['id'] ); ?>-title"><?php echo esc_html( $args['heading'] ); ?></h2>
		</div>
		<?php get_template_part( 'template-parts/components/card-rail', null, array( 'slides' => $args['slides'], 'class' => 'pd-product-rail', 'label' => $args['heading'] ) ); ?>
	</div>
</section>
