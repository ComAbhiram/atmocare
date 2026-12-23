<?php
/**
 * Services: pages with the "Service" template, and their sub services (template "Sub service", child pages of a
 * service). They stay normal pages, so their addresses, links and SEO data never change, but the dashboard lists and adds
 * them under their own "Services" menu instead of "Pages".
 *
 * Header: with one published service the main menu shows it as a plain link. From the second one on, that link becomes a
 * "Services" dropdown with every published service (order: the page's "Order" setting, then title).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

const ATMOCARE_SERVICE_TEMPLATES = array(
	'service' => 'page-templates/scent-contracting.php',
	'project' => 'page-templates/scent-project.php',
);

/**
 * Published main services in menu order. Sub services never count, so they do not turn the header link into a dropdown.
 *
 * @return WP_Post[]
 */
function atmocare_services(): array {
	return get_pages(
		array(
			'meta_key'     => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'   => ATMOCARE_SERVICE_TEMPLATES['service'], // phpcs:ignore WordPress.DB.SlowDBQuery
			'parent'       => 0,
			'sort_column'  => 'menu_order,post_title',
			'hierarchical' => false,
		)
	) ?: array();
}

/**
 * Main menu: replaces the service links with one "Services" item once there are two or more services.
 *
 * @param array $items From atmocare_menu_items(), each with 'page' = linked page ID or 0.
 */
function atmocare_services_menu( array $items ): array {
	$services = atmocare_services();
	$ids      = wp_list_pluck( $services, 'ID' );
	$linked   = array_filter( $items, static fn( $i ) => in_array( $i['page'], $ids, true ) );
	if ( count( $services ) < 2 || ! $linked ) {
		return $items;
	}
	$here  = is_page() ? array_merge( array( get_queried_object_id() ), get_post_ancestors( get_queried_object_id() ) ) : array();
	$group = array(
		'title'    => __( 'Services', 'atmocare' ),
		'url'      => '',
		'current'  => (bool) array_intersect( $ids, $here ),
		'target'   => '',
		'classes'  => array(),
		'page'     => 0,
		'children' => array_map(
			static fn( $p ) => array( 'title' => get_the_title( $p ), 'url' => get_permalink( $p ), 'current' => is_page( $p->ID ), 'target' => '' ),
			$services
		),
	);
	$items[ array_key_first( $linked ) ] = $group;
	return array_values( array_diff_key( $items, array_slice( $linked, 1, null, true ) ) );
}

/**
 * Prints the "Services" dropdown (desktop) or accordion (mobile menu).
 *
 * @param array  $item    Item with 'children'.
 * @param string $context 'desktop' or 'mobile'.
 */
function atmocare_services_menu_item( array $item, string $context ): void {
	$mobile = 'mobile' === $context;
	$id     = $mobile ? 'mobile-services' : 'services-menu';
	?>
	<li class="<?php echo $mobile ? 'mobile-nav__group' : 'category-nav__drop'; ?>"<?php echo $mobile ? '' : ' data-mega'; ?>>
		<button class="<?php echo $mobile ? 'mobile-nav__toggle' : 'category-nav__trigger'; ?><?php echo $item['current'] ? ' is-current' : ''; ?>" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr( $id ); ?>" <?php echo $mobile ? 'data-mobile-group' : 'data-mega-toggle'; ?>><?php echo esc_html( $item['title'] ); ?><?php echo atmocare_icon( 'i-chevron', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		<ul class="<?php echo $mobile ? 'mobile-nav__sub' : 'nav-drop'; ?>" id="<?php echo esc_attr( $id ); ?>" hidden>
			<?php foreach ( $item['children'] as $child ) : ?>
				<li><?php atmocare_menu_link( $child ); ?></li>
			<?php endforeach; ?>
		</ul>
	</li>
	<?php
}

if ( ! is_admin() ) {
	return;
}

/**
 * Sub-service pages used by the cards of a service.
 *
 * @return int[]
 */
function atmocare_service_card_pages( int $service ): array {
	return array_filter( array_map( static fn( $c ) => absint( $c['page'] ?? 0 ), array_filter( (array) atmocare_field( 'projects_cards', $service ), 'is_array' ) ) );
}

// A new sub service starts under the first service. Once another service has a card for it, and its own parent has none,
// it moves there, so its breadcrumb and address name the right service (QA #82).
add_action(
	'acf/save_post',
	static function ( $post_id ) {
		if ( ! is_numeric( $post_id ) || 'publish' !== get_post_status( (int) $post_id ) || ATMOCARE_SERVICE_TEMPLATES['service'] !== get_page_template_slug( (int) $post_id ) ) {
			return;
		}
		foreach ( atmocare_service_card_pages( (int) $post_id ) as $page ) {
			$parent = wp_get_post_parent_id( $page );
			if ( (int) $post_id !== $parent && ATMOCARE_SERVICE_TEMPLATES['project'] === get_page_template_slug( $page ) && ( ! $parent || ! in_array( $page, atmocare_service_card_pages( $parent ), true ) ) ) {
				wp_update_post( array( 'ID' => $page, 'post_parent' => (int) $post_id ) );
			}
		}
	},
	20
);

// The same sub service cannot be chosen in two cards (QA #84).
add_filter(
	'acf/validate_value/key=field_atmo_sc_card_page',
	static function ( $valid, $value ) {
		if ( true !== $valid || ! $value ) {
			return $valid;
		}
		$rows  = (array) ( $_POST['acf']['field_atmo_sc_projects_cards'] ?? array() ); // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput -- checked by SCF; only compared.
		$pages = array_map( static fn( $r ) => is_array( $r ) ? absint( $r['field_atmo_sc_card_page'] ?? 0 ) : 0, $rows );
		return count( array_keys( $pages, absint( $value ), true ) ) > 1 ? __( 'This sub service is already used by another card. Choose a different one.', 'atmocare' ) : $valid;
	},
	10,
	2
);

/**
 * Dashboard screen being viewed: 'service', 'project' or ''. Covers the Services list, the add links and the editor.
 */
function atmocare_service_screen(): string {
	global $pagenow;
	$kind = sanitize_key( $_GET['atmocare_service'] ?? '' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only selects a view.
	if ( 'post.php' === $pagenow ) {
		return (string) array_search( get_page_template_slug( absint( $_GET['post'] ?? 0 ) ), ATMOCARE_SERVICE_TEMPLATES, true ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}
	return in_array( $pagenow, array( 'edit.php', 'post-new.php' ), true ) && isset( ATMOCARE_SERVICE_TEMPLATES[ $kind ] ) ? $kind : '';
}

add_action(
	'admin_menu',
	static function () {
		$list = 'edit.php?post_type=page&amp;atmocare_service=service';
		add_menu_page( __( 'Services', 'atmocare' ), __( 'Services', 'atmocare' ), 'edit_pages', $list, '', 'dashicons-screenoptions', 21 );
		add_submenu_page( $list, __( 'Services', 'atmocare' ), __( 'All Services', 'atmocare' ), 'edit_pages', $list );
		add_submenu_page( $list, __( 'Sub Services', 'atmocare' ), __( 'All Sub Services', 'atmocare' ), 'edit_pages', 'edit.php?post_type=page&amp;atmocare_service=project' );
		add_submenu_page( $list, __( 'Add Service', 'atmocare' ), __( 'Add Service', 'atmocare' ), 'edit_pages', 'post-new.php?post_type=page&amp;atmocare_service=service' );
		add_submenu_page( $list, __( 'Add Sub Service', 'atmocare' ), __( 'Add Sub Service', 'atmocare' ), 'edit_pages', 'post-new.php?post_type=page&amp;atmocare_service=project' );
	}
);

// Keep "Services" open and highlighted on its own screens.
add_filter(
	'parent_file',
	static function ( $file ) {
		if ( ! atmocare_service_screen() ) {
			return $file;
		}
		// WordPress would pick "Pages" again because its link has the same file and post type; an added view avoids the match.
		foreach ( $GLOBALS['submenu']['edit.php?post_type=page'] ?? array() as $i => $item ) {
			if ( $GLOBALS['pagenow'] . '?post_type=page' === $item[2] ) {
				$GLOBALS['submenu']['edit.php?post_type=page'][ $i ][2] .= '&amp;post_status=all'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
			}
		}
		return 'edit.php?post_type=page&amp;atmocare_service=service';
	}
);
add_filter(
	'submenu_file',
	static function ( $file ) {
		$kind = atmocare_service_screen();
		if ( ! $kind ) {
			return $file;
		}
		return ( 'post-new.php' === $GLOBALS['pagenow'] ? 'post-new.php' : 'edit.php' ) . "?post_type=page&amp;atmocare_service=$kind";
	}
);

/**
 * "All" and "Trash" links above the Services and Sub Services lists.
 */
function atmocare_service_views(): array {
	$url   = admin_url( 'edit.php?post_type=page&atmocare_service=' . atmocare_service_screen() );
	$trash = 'trash' === get_query_var( 'post_status' );
	$link  = static fn( $href, $label, $current ) => sprintf( '<a href="%s"%s>%s</a>', esc_url( $href ), $current ? ' class="current" aria-current="page"' : '', esc_html( $label ) );
	return array(
		'all'   => $link( $url, __( 'All', 'atmocare' ), ! $trash ),
		'trash' => $link( add_query_arg( 'post_status', 'trash', $url ), __( 'Trash', 'atmocare' ), $trash ),
	);
}

// Services and sub services have their own lists (QA #83); the Pages list shows everything else.
add_action(
	'pre_get_posts',
	static function ( WP_Query $query ) {
		if ( 'edit.php' !== $GLOBALS['pagenow'] || ! $query->is_main_query() || 'page' !== $query->get( 'post_type' ) ) {
			return;
		}
		$kind = atmocare_service_screen();
		$rule = array( 'key' => '_wp_page_template', 'value' => $kind ? ATMOCARE_SERVICE_TEMPLATES[ $kind ] : array_values( ATMOCARE_SERVICE_TEMPLATES ) );
		$query->set(
			'meta_query', // phpcs:ignore WordPress.DB.SlowDBQuery
			$kind
				? array( $rule )
				: array( 'relation' => 'OR', $rule + array( 'compare' => 'NOT IN' ), array( 'key' => '_wp_page_template', 'compare' => 'NOT EXISTS' ) )
		);
	}
);

add_action(
	'load-edit.php',
	static function () {
		if ( 'page' !== ( $GLOBALS['typenow'] ?? '' ) ) {
			return;
		}
		$kind     = atmocare_service_screen();
		$services = (bool) $kind;
		// WordPress counts all pages together, so the totals beside All / Published would be wrong in both lists.
		add_filter( 'views_edit-page', static fn( $views ) => $services ? atmocare_service_views() : preg_replace( '~\s*<span class="count">.*?</span>~', '', $views ) );
		if ( ! $services ) {
			return;
		}
		$labels = get_post_type_object( 'page' )->labels;
		$sub    = 'project' === $kind;
		$labels->name         = $sub ? __( 'Sub Services', 'atmocare' ) : __( 'Services', 'atmocare' );
		$labels->add_new_item = $sub ? __( 'Add Sub Service', 'atmocare' ) : __( 'Add Service', 'atmocare' );
		$labels->search_items = $sub ? __( 'Search Sub Services', 'atmocare' ) : __( 'Search Services', 'atmocare' );
		add_filter( 'admin_url', static fn( $url, $path ) => 'post-new.php?post_type=page' === $path ? add_query_arg( 'atmocare_service', $kind, $url ) : $url, 10, 2 );
		add_action( 'restrict_manage_posts', static fn() => print '<input type="hidden" name="atmocare_service" value="' . esc_attr( $kind ) . '">' ); // Searching stays in this list.
	}
);

// "Add Service" and "Add Sub Service" start with the right template; a sub service starts
// under the first service (Page > Parent changes it), so it is never listed as a main service.
add_filter(
	'wp_insert_post_data',
	static function ( array $data ): array {
		if ( 'page' === $data['post_type'] && 'auto-draft' === $data['post_status'] && 'post-new.php' === $GLOBALS['pagenow'] && 'project' === atmocare_service_screen() ) {
			$services            = atmocare_services();
			$data['post_parent'] = $services[0]->ID ?? 0;
		}
		return $data;
	}
);
add_action(
	'wp_insert_post',
	static function ( int $post_id, WP_Post $post ) {
		if ( 'page' === $post->post_type && 'auto-draft' === $post->post_status && 'post-new.php' === $GLOBALS['pagenow'] && atmocare_service_screen() ) {
			update_post_meta( $post_id, '_wp_page_template', ATMOCARE_SERVICE_TEMPLATES[ atmocare_service_screen() ] );
		}
	},
	10,
	2
);

// "Sub-service page" of a card: the list is part of the form, so it never has to be fetched while the editor is open.
add_filter(
	'acf/prepare_field/key=field_atmo_sc_card_page',
	static function ( $field ) {
		$subs  = __( 'Sub services', 'atmocare' );
		$other = __( 'Other pages', 'atmocare' );
		$list  = array( $subs => array(), $other => array() );
		foreach ( get_pages( array( 'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ) ) ) ?: array() as $page ) {
			$group = ATMOCARE_SERVICE_TEMPLATES['project'] === get_page_template_slug( $page ) ? $subs : $other;
			$list[ $group ][ $page->ID ] = 'publish' === $page->post_status ? $page->post_title : sprintf( /* translators: %s: page title */ __( '%s (not published)', 'atmocare' ), $page->post_title );
		}
		$field['choices'] = array_filter( $list );
		return $field;
	}
);
