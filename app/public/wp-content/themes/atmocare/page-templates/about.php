<?php
/**
 * Template Name: About
 *
 * Profile, Aroma Solutions, Vision / Mission / Values and the closing banner, all from the "About page" fields.
 * Each section renders nothing when switched off or left without a heading.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

get_header();
$atmocare_pid = get_queried_object_id();
?>
<main id="main">
	<?php get_template_part( 'template-parts/sections/page-hero', null, array( 'post_id' => $atmocare_pid ) ); ?>

	<?php
	if ( atmocare_is_visible( 'profile_visible', $atmocare_pid ) && '' !== atmocare_text( 'profile_title', $atmocare_pid ) ) :
		$atmocare_photos  = array_filter( array_map( static fn( $f ) => atmocare_image_id( atmocare_field( $f, $atmocare_pid ) ), array( 'wide' => 'profile_photo_wide', 'tall' => 'profile_photo_tall', 'side' => 'profile_photo_side' ) ) );
		$atmocare_cert    = wp_get_attachment_url( (int) atmocare_field( 'cert_file', $atmocare_pid ) );
		$atmocare_figures = array_filter( (array) atmocare_field( 'profile_figures', $atmocare_pid ), static fn( $r ) => is_array( $r ) && '' !== trim( (string) ( $r['label'] ?? '' ) ) );
		$atmocare_video   = wp_get_attachment_url( (int) atmocare_field( 'profile_video', $atmocare_pid ) );
		$atmocare_poster  = atmocare_image_id( atmocare_field( 'profile_video_poster', $atmocare_pid ) );
		$atmocare_vlabel  = atmocare_text( 'profile_video_label', $atmocare_pid ) ?: __( 'Video', 'atmocare' );
		?>
		<section class="section" id="profile" aria-labelledby="profile-title">
			<div class="container">
				<div class="profile">
					<div class="profile__intro reveal">
						<?php atmocare_section_heading( 'profile', 'profile-title', '', $atmocare_pid, '', 'profile__brand' ); ?>
						<div class="profile__text"><?php echo wp_kses_post( (string) atmocare_field( 'profile_body', $atmocare_pid ) ); ?></div>
					</div>
					<?php if ( ! empty( $atmocare_photos['wide'] ) ) : ?>
						<div class="profile__shot profile__shot--wide reveal"><?php echo wp_get_attachment_image( $atmocare_photos['wide'], 'large', false, array( 'alt' => '', 'loading' => 'lazy' ) ); ?></div>
					<?php endif; ?>
					<?php if ( ! empty( $atmocare_photos['tall'] ) || ! empty( $atmocare_photos['side'] ) ) : ?>
						<div class="profile__pair reveal">
							<?php foreach ( array( 'tall', 'side' ) as $atmocare_key ) : ?>
								<?php if ( ! empty( $atmocare_photos[ $atmocare_key ] ) ) : ?>
									<div class="profile__shot"><?php echo wp_get_attachment_image( $atmocare_photos[ $atmocare_key ], 'large', false, array( 'alt' => '', 'loading' => 'lazy' ) ); ?></div>
								<?php endif; ?>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
					<div class="profile__more reveal">
						<div class="profile__text"><?php echo wp_kses_post( (string) atmocare_field( 'profile_more', $atmocare_pid ) ); ?></div>
						<?php if ( $atmocare_cert ) : ?>
							<a class="cert-link" href="<?php echo esc_url( $atmocare_cert ); ?>" target="_blank" rel="noopener">
								<span class="cert-link__icon" aria-hidden="true"><?php echo atmocare_icon( 'i-cert' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<span class="cert-link__text"><span class="cert-link__title"><?php echo esc_html( atmocare_text( 'cert_title', $atmocare_pid ) ); ?></span><span class="cert-link__sub"><?php echo esc_html( atmocare_text( 'cert_sub', $atmocare_pid ) ); ?><span class="visually-hidden"> <?php esc_html_e( '(opens in a new tab)', 'atmocare' ); ?></span></span></span>
								<?php echo atmocare_icon( 'i-arrow', 'icon icon--sm cert-link__arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						<?php endif; ?>
						<?php if ( $atmocare_figures || $atmocare_video ) : ?>
							<div class="profile__stats">
								<?php if ( $atmocare_figures ) : ?>
									<ul class="profile__usps">
										<?php foreach ( $atmocare_figures as $atmocare_fig ) : ?>
											<?php $atmocare_num = (int) ( $atmocare_fig['number'] ?? 0 ); ?>
											<li class="profile__usp">
												<span class="profile__usp-num"><span data-countup="<?php echo esc_attr( $atmocare_num ); ?>"<?php echo $atmocare_num < 10 ? ' data-pad="2"' : ''; ?>><?php echo esc_html( $atmocare_num < 10 ? sprintf( '%02d', $atmocare_num ) : $atmocare_num ); ?></span><?php if ( ! empty( $atmocare_fig['plus'] ) ) : ?><span class="profile__plus" aria-hidden="true">+</span><?php endif; ?></span>
												<span class="profile__usp-label"><?php echo esc_html( $atmocare_fig['label'] ); ?></span>
												<?php if ( ! empty( $atmocare_fig['note'] ) ) : ?><span class="profile__usp-note"><?php echo esc_html( $atmocare_fig['note'] ); ?></span><?php endif; ?>
											</li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
								<?php if ( $atmocare_video ) : ?>
									<div class="profile__clip">
										<video src="<?php echo esc_url( $atmocare_video ); ?>"<?php echo $atmocare_poster ? ' poster="' . esc_url( (string) wp_get_attachment_image_url( $atmocare_poster, 'medium_large' ) ) . '"' : ''; ?> autoplay muted loop playsinline preload="metadata" aria-hidden="true"></video>
										<button class="profile__clip-btn" type="button" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: video description */ __( 'Play video: %s', 'atmocare' ), $atmocare_vlabel ) ); ?>" data-clip-video="<?php echo esc_url( $atmocare_video ); ?>"><span class="profile__clip-play"><?php echo atmocare_icon( 'i-play' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></button>
									</div>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
			<?php if ( $atmocare_video ) : ?>
				<dialog class="testi-player" data-clip-player aria-label="<?php esc_attr_e( 'Video', 'atmocare' ); ?>">
					<video controls playsinline></video>
					<button class="round-btn testi-player__close" type="button" aria-label="<?php esc_attr_e( 'Close video', 'atmocare' ); ?>" data-clip-close><?php echo atmocare_icon( 'i-close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
				</dialog>
			<?php endif; ?>
		</section>
	<?php endif; ?>

	<?php if ( atmocare_is_visible( 'aroma_visible', $atmocare_pid ) && '' !== atmocare_text( 'aroma_title', $atmocare_pid ) ) : ?>
		<?php $atmocare_aroma = atmocare_image_id( atmocare_field( 'aroma_image', $atmocare_pid ) ); ?>
		<section class="section aroma" id="aroma-solutions" aria-labelledby="aroma-title">
			<div class="container">
				<div class="aroma__grid">
					<div class="aroma__body reveal">
						<?php atmocare_section_heading( 'aroma', 'aroma-title', '', $atmocare_pid ); ?>
						<div class="aroma__text"><?php echo wp_kses_post( (string) atmocare_field( 'aroma_body', $atmocare_pid ) ); ?></div>
					</div>
					<?php if ( $atmocare_aroma ) : ?>
						<figure class="aroma__media reveal"><?php echo wp_get_attachment_image( $atmocare_aroma, 'large', false, array( 'loading' => 'lazy' ) ); ?></figure>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( atmocare_is_visible( 'values_visible', $atmocare_pid ) && '' !== atmocare_text( 'values_title', $atmocare_pid ) ) : ?>
		<?php
		$atmocare_cards  = array(
			'vision'  => array( 'i-eye', ' purpose__card--dark' ),
			'mission' => array( 'i-target', '' ),
		);
		$atmocare_values = array_filter( (array) atmocare_field( 'values_items', $atmocare_pid ), static fn( $r ) => is_array( $r ) && '' !== trim( (string) ( $r['title'] ?? '' ) ) );
		?>
		<section class="section" id="values" aria-labelledby="values-title">
			<div class="container">
				<?php atmocare_section_heading( 'values', 'values-title', 'section-heading--center section-heading--wide reveal', $atmocare_pid, 'values__title' ); ?>
				<div class="purpose">
					<?php foreach ( $atmocare_cards as $atmocare_key => list( $atmocare_icon, $atmocare_mod ) ) : ?>
						<?php
						$atmocare_items = array_filter( array_map( static fn( $r ) => trim( (string) ( $r['text'] ?? '' ) ), (array) atmocare_field( "{$atmocare_key}_items", $atmocare_pid ) ) );
						if ( ! $atmocare_items ) {
							continue;
						}
						?>
						<article class="purpose__card<?php echo esc_attr( $atmocare_mod ); ?> reveal" aria-labelledby="<?php echo esc_attr( $atmocare_key ); ?>-title">
							<div class="purpose__head">
								<span class="purpose__icon" aria-hidden="true"><?php echo atmocare_icon( $atmocare_icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<h3 class="purpose__title" id="<?php echo esc_attr( $atmocare_key ); ?>-title"><?php echo esc_html( atmocare_text( "{$atmocare_key}_title", $atmocare_pid ) ); ?></h3>
							</div>
							<ol class="purpose__list">
								<?php foreach ( $atmocare_items as $atmocare_item ) : ?><li><?php echo esc_html( $atmocare_item ); ?></li><?php endforeach; ?>
							</ol>
						</article>
					<?php endforeach; ?>
				</div>
				<?php if ( $atmocare_values ) : ?>
					<h3 class="purpose__label reveal" id="values-list-title"><?php echo esc_html( atmocare_text( 'values_label', $atmocare_pid ) ); ?></h3>
					<ul class="values reveal" aria-labelledby="values-list-title">
						<?php foreach ( $atmocare_values as $atmocare_value ) : ?>
							<li class="value">
								<div class="value__top"><span class="value__icon" aria-hidden="true"><?php echo atmocare_icon( (string) ( $atmocare_value['icon'] ?? 'i-leaf' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></div>
								<h4 class="value__title"><?php echo esc_html( $atmocare_value['title'] ); ?></h4>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php get_template_part( 'template-parts/sections/cta', null, array( 'post_id' => $atmocare_pid ) ); ?>
</main>
<?php
get_footer();
