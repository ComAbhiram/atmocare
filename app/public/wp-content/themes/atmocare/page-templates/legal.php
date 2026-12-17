<?php
/**
 * Template Name: Legal
 *
 * Policy page: title, introduction and date, a numbered "On this page" list built from the content's Heading 2s,
 * the text in numbered sections, then links to the other policy pages.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

get_header();
$atmocare_pid     = get_queried_object_id();
$atmocare_content = apply_filters( 'the_content', get_post_field( 'post_content', $atmocare_pid ) );

// Split the content at each <h2>: text before the first heading stays as an unnumbered intro.
$atmocare_parts    = preg_split( '/(?=<h2[\s>])/i', (string) $atmocare_content );
$atmocare_intro    = ( $atmocare_parts && ! preg_match( '/^<h2[\s>]/i', $atmocare_parts[0] ) ) ? array_shift( $atmocare_parts ) : '';
$atmocare_sections = array();
$atmocare_used     = array();
foreach ( $atmocare_parts as $atmocare_part ) {
	if ( ! preg_match( '/^<h2[^>]*>(.*?)<\/h2>/is', $atmocare_part, $atmocare_m ) ) {
		continue;
	}
	$atmocare_title = trim( wp_strip_all_tags( $atmocare_m[1] ) );
	$atmocare_id    = sanitize_title( $atmocare_title ) ?: 'section';
	while ( isset( $atmocare_used[ $atmocare_id ] ) ) {
		$atmocare_id .= '-2';
	}
	$atmocare_used[ $atmocare_id ] = true;
	$atmocare_sections[]           = array(
		'id'    => $atmocare_id,
		'title' => $atmocare_title,
		'body'  => substr( $atmocare_part, strlen( $atmocare_m[0] ) ),
	);
}
$atmocare_lead    = atmocare_text( 'legal_lead', $atmocare_pid );
$atmocare_updated = (string) atmocare_field( 'legal_updated', $atmocare_pid );
$atmocare_others  = get_pages(
	array(
		'meta_key'     => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'   => 'page-templates/legal.php', // phpcs:ignore WordPress.DB.SlowDBQuery
		'exclude'      => array( $atmocare_pid ),
		'sort_column'  => 'menu_order,post_title',
		'hierarchical' => false,
	)
);
$atmocare_more    = atmocare_text( 'legal_more_title', $atmocare_pid );
$atmocare_num     = static fn( int $i ) => str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT );
?>
<main id="main">
	<section class="ct-hero lg-hero" aria-labelledby="page-title">
		<div class="container">
			<nav class="breadcrumb breadcrumb--dark" aria-label="<?php esc_attr_e( 'Breadcrumb', 'atmocare' ); ?>">
				<ol>
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'atmocare' ); ?></a></li>
					<li aria-current="page"><?php echo esc_html( get_the_title( $atmocare_pid ) ); ?></li>
				</ol>
			</nav>
			<h1 class="ct-hero__title lg-hero__title" id="page-title"><?php echo esc_html( get_the_title( $atmocare_pid ) ); ?></h1>
			<?php if ( $atmocare_lead || $atmocare_updated ) : ?>
				<div class="lg-hero__foot">
					<?php if ( $atmocare_lead ) : ?>
						<p class="lg-hero__lead"><?php echo esc_html( $atmocare_lead ); ?></p>
					<?php endif; ?>
					<?php if ( $atmocare_updated && strtotime( $atmocare_updated ) ) : ?>
						<p class="lg-hero__date"><?php esc_html_e( 'Last updated', 'atmocare' ); ?> <time datetime="<?php echo esc_attr( $atmocare_updated ); ?>"><?php echo esc_html( date_i18n( 'j F Y', strtotime( $atmocare_updated ) ) ); ?></time></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="lg-body">
		<div class="container lg-body__inner">
			<?php if ( $atmocare_sections ) : ?>
				<aside class="lg-aside">
					<details class="lg-toc" open data-toc>
						<summary class="lg-toc__title"><?php esc_html_e( 'On this page', 'atmocare' ); ?><?php echo atmocare_icon( 'i-plus', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
						<nav aria-label="<?php esc_attr_e( 'On this page', 'atmocare' ); ?>">
							<ol>
								<?php foreach ( $atmocare_sections as $atmocare_i => $atmocare_s ) : ?>
									<li><a href="#<?php echo esc_attr( $atmocare_s['id'] ); ?>" data-toc-link><span class="lg-toc__num"><?php echo esc_html( $atmocare_num( $atmocare_i ) ); ?></span><?php echo esc_html( $atmocare_s['title'] ); ?></a></li>
								<?php endforeach; ?>
							</ol>
						</nav>
					</details>
				</aside>
			<?php endif; ?>
			<article class="lg-content">
				<?php echo wp_kses_post( $atmocare_intro ); ?>
				<?php foreach ( $atmocare_sections as $atmocare_i => $atmocare_s ) : ?>
					<section class="lg-section" id="<?php echo esc_attr( $atmocare_s['id'] ); ?>" aria-labelledby="<?php echo esc_attr( $atmocare_s['id'] ); ?>-title">
						<h2 class="lg-section__title" id="<?php echo esc_attr( $atmocare_s['id'] ); ?>-title"><span class="lg-section__num"><?php echo esc_html( $atmocare_num( $atmocare_i ) ); ?></span><?php echo esc_html( $atmocare_s['title'] ); ?></h2>
						<?php echo wp_kses_post( $atmocare_s['body'] ); ?>
					</section>
				<?php endforeach; ?>
			</article>
		</div>
	</section>

	<?php if ( $atmocare_more && $atmocare_others ) : ?>
		<section class="lg-more" aria-labelledby="more-title">
			<div class="container">
				<h2 class="lg-more__title" id="more-title"><?php echo esc_html( $atmocare_more ); ?></h2>
				<ul class="lg-more__list">
					<?php foreach ( $atmocare_others as $atmocare_o ) : ?>
						<li><a class="lg-more__card" href="<?php echo esc_url( get_permalink( $atmocare_o ) ); ?>"><span><?php echo esc_html( get_the_title( $atmocare_o ) ); ?></span><?php echo atmocare_icon( 'i-arrow', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>
</main>
<?php
get_footer();
