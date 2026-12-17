<?php
/** Decorative show-filter icons copied unchanged from the approved shop. @package Atmocare */
defined( 'ABSPATH' ) || exit;
?>
<?php if ( 'best' === ($args['value'] ?? '') ) : ?>
<svg class="fest fest--trophy" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><defs><clipPath id="fest-cup"><path d="M6.5 3.5h11V9a5.5 5.5 0 0 1-11 0Z"/></clipPath></defs><path d="M6.6 5.8H4.3a.7.7 0 0 0-.7.8c.3 2.6 1.9 4.3 4.4 4.6M17.4 5.8h2.3a.7.7 0 0 1 .7.8c-.3 2.6-1.9 4.3-4.4 4.6" fill="none" stroke="#E0A100" stroke-width="1.6" stroke-linecap="round"/><path d="M6.5 3.5h11V9a5.5 5.5 0 0 1-11 0Z" fill="#FFC83D"/><path d="M12 3.5h5.5V9A5.5 5.5 0 0 1 12 14.5Z" fill="#F5B301"/><path d="M12 5.4l.8 1.6 1.8.3-1.3 1.2.3 1.8-1.6-.8-1.6.8.3-1.8-1.3-1.2 1.8-.3Z" fill="#fff"/><path d="M10.8 14.2h2.4v3.3h-2.4Z" fill="#E0A100"/><rect x="7.5" y="17.5" width="9" height="3.2" rx=".9" fill="#8D5524"/><rect x="9.5" y="18.6" width="5" height="1" rx=".5" fill="#C98B4B"/><g clip-path="url(#fest-cup)"><path class="fest__shine" d="M7.5 2h2.2l-3.4 13H4.1Z" fill="#fff" opacity=".55"/></g></svg>
<?php endif; ?>

<?php if ( 'sale' === ($args['value'] ?? '') ) : ?>
<svg class="fest fest--popper" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><g class="fest__cone"><path d="M3.2 20.8 8 8.9l7.1 7.1Z" fill="#FFC83D"/><path d="M5.1 16.1l2.8 2.8M6.6 12.4l4.8 4.8" stroke="#5E2187" stroke-width="1.5" stroke-linecap="round"/><path d="M8 8.9l7.1 7.1" stroke="#E0A100" stroke-width="1.7" stroke-linecap="round"/></g><g class="fest__confetti"><rect x="12.6" y="3.6" width="2.4" height="1.3" rx=".6" fill="#F06292" transform="rotate(-32 13.8 4.25)"/><circle cx="18.6" cy="7.6" r="1.05" fill="#26A69A"/><circle cx="10.2" cy="3.4" r=".9" fill="#7E3DB0"/><path d="M15.8 11.4c.9-.9 2.2-.8 3.1 0" fill="none" stroke="#F06292" stroke-width="1.3" stroke-linecap="round"/><rect x="19.2" y="13.3" width="2.3" height="1.3" rx=".6" fill="#FFC83D" transform="rotate(35 20.35 13.95)"/><path d="M12.6 7.9c.3-1.2 1.3-1.8 2.4-1.5" fill="none" stroke="#26A69A" stroke-width="1.3" stroke-linecap="round"/><circle cx="20.6" cy="3.8" r=".8" fill="#FFC83D"/></g></svg>
<?php endif; ?>

<?php if ( 'new' === ($args['value'] ?? '') ) : ?>
<svg class="fest fest--star" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><g class="fest__tail"><path d="M2.4 21.6 10.1 11.7l2.3 2.3Z" fill="#FFB74D"/><path d="M5.2 21.4 11.6 14.6" stroke="#FFE082" stroke-width="1.2" stroke-linecap="round"/></g><path class="fest__star" d="M15.2 2.6l1.8 3.6 4 .6-2.9 2.8.7 4L15.2 11.7l-3.6 1.9.7-4-2.9-2.8 4-.6Z" fill="#FFC83D" stroke="#F5A300" stroke-width=".7" stroke-linejoin="round"/><path class="fest__spark" d="M20.8 15.2l.45 1.1 1.1.45-1.1.45-.45 1.1-.45-1.1-1.1-.45 1.1-.45Z" fill="#FFC83D"/><path class="fest__spark fest__spark--2" d="M6.4 3.8l.35.85.85.35-.85.35-.35.85-.35-.85-.85-.35.85-.35Z" fill="#F06292"/></svg>
<?php endif; ?>
