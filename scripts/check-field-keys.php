<?php
/**
 * Fails when two SCF fields share a key (SCF silently keeps only the last one, which breaks saving and reading).
 * Run: bash scripts/wp.sh eval-file scripts/check-field-keys.php
 */

defined( 'WP_CLI' ) || exit;

$keys  = array();
$walk  = function ( array $fields, string $where ) use ( &$walk, &$keys ) {
	foreach ( $fields as $f ) {
		$keys[ $f['key'] ][] = $where . ' > ' . $f['name'];
		if ( ! empty( $f['sub_fields'] ) ) {
			$walk( $f['sub_fields'], $where . ' > ' . $f['name'] );
		}
	}
};
$files = glob( get_theme_file_path( 'inc/fields/*.php' ) );
/** Stand-in for atmocare_page_blocks(): page sections as one field group. */
function atmocare_check_page_blocks( array $page, array $fields ): array {
	return array( 'key' => $page['key'], 'fields' => $fields );
}
// Re-read the definitions without registering them: capture each group passed to acf_add_local_field_group() or atmocare_page_blocks().
$src = '';
foreach ( $files as $file ) {
	$src .= preg_replace( '/^<\?php/', '', str_replace( array( 'acf_add_local_field_group(', 'atmocare_page_blocks(' ), array( '$GLOBALS[\'atmo_groups\'][] = (', '$GLOBALS[\'atmo_groups\'][] = \\atmocare_check_page_blocks(' ), file_get_contents( $file ) ) );
}
$GLOBALS['atmo_groups'] = array();
eval( 'namespace AtmoCheck; ' . str_replace( 'defined( \'ABSPATH\' ) || exit;', '', $src ) ); // phpcs:ignore Squiz.PHP.Eval
foreach ( $GLOBALS['atmo_groups'] as $group ) {
	$walk( $group['fields'], $group['key'] );
}
$dupes = array_filter( $keys, fn( $w ) => count( $w ) > 1 );
foreach ( $dupes as $key => $where ) {
	WP_CLI::warning( "{$key}: " . implode( ' | ', $where ) );
}
$dupes ? WP_CLI::error( count( $dupes ) . ' duplicate field keys.' ) : WP_CLI::success( count( $keys ) . ' field keys, all unique.' );
