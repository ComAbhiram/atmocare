<?php
/**
 * Policy page heading: breadcrumb, title, introduction and date.
 *
 * page_id: page whose title is shown, when post_id is an editor block.
 *
 * Args: post_id (field source).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid = $args['post_id'] ?? get_queried_object_id();
if ( ! atmocare_is_visible( 'legal_intro_visible', $atmocare_pid ) ) {
	return;
}
$atmocare_page    = $args['page_id'] ?? $atmocare_pid;
$atmocare_lead    = atmocare_text( 'legal_lead', $atmocare_pid );
$atmocare_updated = (string) get_post_modified_time( 'Y-m-d', false, $atmocare_page ); // The day the policy was last saved (QA #3).
?>
<section class="ct-hero lg-hero" aria-labelledby="page-title">
	<div class="container">
		<nav class="breadcrumb breadcrumb--dark" aria-label="<?php esc_attr_e( 'Breadcrumb', 'atmocare' ); ?>">
			<ol>
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'atmocare' ); ?></a></li>
				<li aria-current="page"><?php echo esc_html( get_the_title( $atmocare_page ) ); ?></li>
			</ol>
		</nav>
		<h1 class="ct-hero__title lg-hero__title" id="page-title"><?php echo esc_html( get_the_title( $atmocare_page ) ); ?></h1>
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
