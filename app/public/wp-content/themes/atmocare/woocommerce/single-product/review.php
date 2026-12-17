<?php
/** Approved review card, retaining native review hooks. Walker closes li. @package Atmocare @version 2.6.0 */
defined( 'ABSPATH' ) || exit;
?>
<li <?php comment_class( 1 === $depth ? 'swiper-slide' : '' ); ?> id="li-comment-<?php comment_ID(); ?>">
	<article class="review-card" id="comment-<?php comment_ID(); ?>">
		<header class="review-card__head">
			<?php do_action( 'woocommerce_review_before', $comment ); ?>
			<div class="review-card__by"><?php do_action( 'woocommerce_review_meta', $comment ); ?></div>
		</header>
		<?php do_action( 'woocommerce_review_before_comment_meta', $comment ); ?>
		<div class="review-card__text">
			<?php
			do_action( 'woocommerce_review_before_comment_text', $comment );
			do_action( 'woocommerce_review_comment_text', $comment );
			do_action( 'woocommerce_review_after_comment_text', $comment );
			?>
		</div>
	</article>
