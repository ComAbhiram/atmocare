<?php
/**
 * 404 (approved design: 404.html). Copy, buttons and cards from Shared Sections > 404 Page; the smoky "404" stage
 * is decorative design markup.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

get_header();
$atmocare_title  = atmocare_text( 'error_title', 'option' );
$atmocare_text   = atmocare_text( 'error_text', 'option' );
$atmocare_search = atmocare_text( 'error_search_label', 'option' );
$atmocare_more   = atmocare_text( 'error_more_title', 'option' );
$atmocare_cards  = array_filter( (array) atmocare_field( 'error_cards', 'option' ), static fn( $c ) => is_array( $c ) && ! empty( $c['url'] ) && ! empty( $c['title'] ) );
$atmocare_arrow  = atmocare_icon( 'i-arrow', 'icon icon--sm' );
?>
<main id="main">
	<section class="err" aria-labelledby="page-title">
		<div class="container err__inner">
			<div class="err__stage" aria-hidden="true">
        <svg class="err-fume" viewBox="0 0 1000 420" role="presentation">
          <defs>
            <linearGradient id="fume-ink" x1="0" y1="0" x2="1" y2="1">
              <stop offset="0" stop-color="#16141A"/>
              <stop offset=".55" stop-color="#2C1B45"/>
              <stop offset="1" stop-color="#16141A"/>
            </linearGradient>
            <filter id="fume" x="-15%" y="-25%" width="130%" height="150%" color-interpolation-filters="sRGB">
              <feTurbulence type="fractalNoise" baseFrequency=".014 .034" numOctaves="4" seed="4" result="warp"/>
              <feDisplacementMap in="SourceGraphic" in2="warp" scale="24" xChannelSelector="R" yChannelSelector="G" result="ragged"/>
              <feGaussianBlur in="ragged" stdDeviation="1.4" result="soft"/>
              <feTurbulence type="fractalNoise" baseFrequency=".03" numOctaves="5" seed="11" result="grain"/>
              <feColorMatrix in="grain" type="luminanceToAlpha" result="grainA"/>
              <feComponentTransfer in="grainA" result="mask"><feFuncA type="linear" slope="2.6" intercept="-.35"/></feComponentTransfer>
              <feComposite in="soft" in2="mask" operator="in" result="cloud"/>
              <feGaussianBlur in="ragged" stdDeviation="9" result="haze"/>
              <feComponentTransfer in="haze" result="hazeSoft"><feFuncA type="linear" slope=".38"/></feComponentTransfer>
              <feMerge><feMergeNode in="hazeSoft"/><feMergeNode in="cloud"/></feMerge>
            </filter>
            <filter id="wisp" x="-100%" y="-100%" width="300%" height="300%">
              <feTurbulence type="fractalNoise" baseFrequency=".05" numOctaves="3" seed="7" result="n"/>
              <feDisplacementMap in="SourceGraphic" in2="n" scale="26" xChannelSelector="R" yChannelSelector="G" result="d"/>
              <feGaussianBlur in="d" stdDeviation="5"/>
            </filter>
            <radialGradient id="orb" cx=".36" cy=".32" r=".75">
              <stop offset="0" stop-color="#FFFFFF"/>
              <stop offset=".35" stop-color="#EDE9FB"/>
              <stop offset=".75" stop-color="#B9A2DA"/>
              <stop offset="1" stop-color="#5E2187"/>
            </radialGradient>
          </defs>
          <g class="err-fume__wisps" filter="url(#wisp)" fill="#2C1B45">
            <ellipse class="err-fume__wisp" cx="190" cy="90" rx="34" ry="16" style="--d:0s"/>
            <ellipse class="err-fume__wisp" cx="470" cy="70" rx="40" ry="18" style="--d:2.2s"/>
            <ellipse class="err-fume__wisp" cx="790" cy="85" rx="36" ry="16" style="--d:4.4s"/>
            <ellipse class="err-fume__wisp" cx="300" cy="120" rx="26" ry="12" style="--d:3.3s"/>
            <ellipse class="err-fume__wisp" cx="880" cy="140" rx="24" ry="11" style="--d:1.1s"/>
          </g>
          <text class="err-fume__digits" x="509" y="352" text-anchor="middle" fill="url(#fume-ink)" filter="url(#fume)">404</text>
          <g class="err-fume__specks" fill="#16141A">
            <circle cx="96" cy="150" r="3" style="--d:.2s"/><circle cx="140" cy="380" r="2" style="--d:1.4s"/>
            <circle cx="330" cy="60" r="2.5" style="--d:2.1s"/><circle cx="385" cy="300" r="1.6" style="--d:.8s"/>
            <circle cx="620" cy="395" r="3" style="--d:2.8s"/><circle cx="700" cy="40" r="2" style="--d:1.9s"/>
            <circle cx="905" cy="260" r="2.4" style="--d:.5s"/><circle cx="955" cy="110" r="1.8" style="--d:3.2s"/>
            <circle cx="560" cy="205" r="1.4" fill="#fff" style="--d:1.1s"/><circle cx="215" cy="250" r="1.4" fill="#fff" style="--d:2.4s"/>
            <circle cx="820" cy="300" r="1.4" fill="#fff" style="--d:.3s"/>
          </g>
          <g class="err-fume__orb">
            <ellipse cx="560" cy="128" rx="118" ry="26" fill="none" stroke="#5E2187" stroke-opacity=".35" stroke-width="2" transform="rotate(-14 560 128)" stroke-dasharray="0 186 600"/>
            <circle cx="560" cy="128" r="72" fill="url(#orb)"/>
            <circle cx="537" cy="104" r="9" fill="#fff" fill-opacity=".55"/>
            <circle cx="586" cy="150" r="5" fill="#5E2187" fill-opacity=".18"/>
            <circle cx="548" cy="160" r="3.5" fill="#5E2187" fill-opacity=".14"/>
            <ellipse cx="560" cy="128" rx="118" ry="26" fill="none" stroke="#5E2187" stroke-opacity=".55" stroke-width="2" transform="rotate(-14 560 128)" stroke-dasharray="0 0 186 600"/>
          </g>
        </svg>
      </div>
			<h1 class="pay-status__title" id="page-title"><?php echo esc_html( $atmocare_title ? $atmocare_title : __( 'Page not found', 'atmocare' ) ); ?></h1>
			<?php if ( $atmocare_text ) : ?>
				<p class="pay-status__text"><?php echo esc_html( $atmocare_text ); ?></p>
			<?php endif; ?>
			<div class="pay-status__actions">
				<?php atmocare_button( atmocare_field( 'error_home', 'option' ), 'btn btn--primary' ); ?>
				<?php atmocare_button( atmocare_field( 'error_shop', 'option' ), 'btn btn--ghost', false ); ?>
				<?php if ( $atmocare_search ) : ?>
					<button class="btn btn--ghost" type="button" aria-controls="search-panel" aria-expanded="false" data-search-open><?php echo atmocare_icon( 'i-search', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $atmocare_search ); ?></button>
				<?php endif; ?>
			</div>
		</div>
		<?php if ( $atmocare_cards ) : ?>
			<div class="container err__more">
				<div class="err__more-head">
					<?php if ( $atmocare_more ) : ?><p class="err__more-title"><?php echo esc_html( $atmocare_more ); ?></p><?php endif; ?>
					<?php $atmocare_contact = atmocare_link( atmocare_field( 'error_contact', 'option' ) ); ?>
					<?php if ( $atmocare_contact && $atmocare_contact['title'] ) : ?>
						<a class="link-arrow" href="<?php echo esc_url( $atmocare_contact['url'] ); ?>"><?php echo esc_html( $atmocare_contact['title'] ); ?><?php echo $atmocare_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<?php endif; ?>
				</div>
				<ul class="err__cards">
					<?php foreach ( $atmocare_cards as $atmocare_card ) : ?>
						<li><a class="err__card" href="<?php echo esc_url( $atmocare_card['url'] ); ?>"><?php echo atmocare_image( $atmocare_card['image'] ?? 0, 'large', array( 'alt' => '', 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="err__card-name"><?php echo esc_html( $atmocare_card['title'] ); ?></span><span class="err__card-go" aria-hidden="true"><?php echo $atmocare_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</section>
</main>
<?php
get_footer();
