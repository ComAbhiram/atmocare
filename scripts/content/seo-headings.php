<?php
/**
 * Heading and copy changes from the owner's PDF "Atmocare homepage heading changes" (2026-12-31): home page, Shared
 * Sections and the product category pages. Sets the listed fields only; running it again changes nothing.
 * Held back until Atmocare confirms: the word "Automatic" in the diffuser heading (no timer is recorded for Dew), the
 * sentence naming clients, and the testimonials. Needs the theme version that has these fields.
 * Usage: bash scripts/wp.sh eval-file scripts/content/seo-headings.php
 */
$home    = (int) get_option( 'page_on_front' );
$product = static function ( string $slug ): int {
	$post = get_page_by_path( $slug, OBJECT, 'product' );
	return $post ? $post->ID : WP_CLI::error( "Product not found: $slug" );
};
$changed = 0;
$set     = static function ( string $key, $value, $where ) use ( &$changed ) {
	$field = acf_get_field( $key ) ?: WP_CLI::error( "Field not found: $key" );
	$now   = get_field( $field['name'], $where, false );
	if ( null === $now || $now != $value ) { // phpcs:ignore Universal.Operators.StrictComparisons -- stored IDs are strings.
		update_field( $key, $value, $where );
		WP_CLI::log( "$where: {$field['name']}" );
		++$changed;
	}
};
// One cell of an existing repeater row. Only rows that still have their old or new title are touched.
$cell = static function ( string $meta, string $value ) use ( $home, &$changed ) {
	if ( get_post_meta( $home, $meta, true ) !== $value ) {
		update_post_meta( $home, $meta, wp_slash( $value ) );
		WP_CLI::log( "$home: $meta" );
		++$changed;
	}
};
$retitle = static function ( string $repeater, array $titles ) use ( $home, $cell ) {
	$rows = (int) get_post_meta( $home, $repeater, true );
	for ( $i = 0; $i < $rows; $i++ ) {
		$old = (string) get_post_meta( $home, "{$repeater}_{$i}_title", true );
		if ( isset( $titles[ $old ] ) ) {
			$cell( "{$repeater}_{$i}_title", $titles[ $old ] );
		}
	}
};

// Hero: every slide says the same, so the page prints it once, with one H1.
$slides = (int) get_post_meta( $home, 'hero_slides', true );
for ( $i = 0; $i < $slides; $i++ ) {
	$cell( "hero_slides_{$i}_eyebrow", 'Transform Your Space' );
	$cell( "hero_slides_{$i}_title", 'Aroma & Fragrance Diffusers in Dubai for Homes and Businesses' );
	$cell( "hero_slides_{$i}_text", 'Atmocare supplies scent diffuser machines, aroma oils and annual scenting contracts for homes, hotels, offices and retail spaces across the UAE.' );
}
$retitle( 'products_cards', array( 'Scent Solutions' => 'Scent Diffuser Machines', 'Aromatic Oils' => 'Aroma Diffuser Oils', 'Scent Contracting' => 'Commercial Scent Contracting' ) );
$retitle( 'why_items', array( 'Premium Fragrance Solutions' => '30+ Aroma Oils to Choose From', 'Professional Scenting Expertise' => '10+ Years of Scenting Experience', 'Solutions for Every Space' => 'Diffusers for Small Rooms to Large Venues' ) );

// The earlier About text moves behind "Read more".
$about = 'Atmocare is a scent marketing company in Dubai with 10+ years of experience, offering customised fragrance solutions for homes, hotels, offices, retail stores, and commercial spaces. We create memorable experiences through premium fragrances and advanced scent diffusers.';
$old   = (string) get_field( 'about_body', $home, false );
if ( $old !== $about ) {
	$set( 'field_atmo_home_about_more', $old, $home );
}
$blog = (array) get_field( 'blog_button', $home, false );
$faq  = array(
	'Which aroma diffuser is right for my space?' => 'Grace suits small areas, Dew medium areas, Regal homes and offices, Mistral lobbies, and Aroma Pro large commercial spaces.',
	'How does an automatic fragrance diffuser work?' => 'It releases fragrance into the air on a set schedule, so the scent stays consistent without manual spraying.',
	'What is the difference between aroma oil and essential oil?' => 'Essential oils are extracted from plants. Aroma oils are blended fragrances and may include synthetic ingredients.',
	'Do you offer scent diffuser contracts for businesses in Dubai?' => 'Yes. Atmocare offers annual scent contracting for commercial spaces.',
	'Which areas do you serve?' => 'Atmocare is based in Umm Ramool, Dubai, and serves customers across the UAE.',
);
foreach ( array(
	'products_title'       => 'Scent Diffusers, Aroma Oils and Scenting Services in the UAE',
	'products_text'        => 'Buy a diffuser for your home, or let us manage scenting for your business.',
	'best_title'           => 'Best-Selling Aroma Oils and Candles',
	'best_text'            => 'Customer favourites for homes, offices and hospitality spaces.',
	'best_products'        => array_map( $product, array( 'exotica-luxurious', 'harmony-signature-collection', 'stormy-desert-arabic', 'touch-me-fresh-and-sweet', 'aromatic-candles' ) ),
	'featured_title'       => 'Fragrance Diffusers for Every Space',
	'featured_text'        => 'Choose by coverage, from small rooms to large commercial areas.',
	'about_title'          => 'Scent Marketing Company in Dubai with 10+ Years of Experience',
	'about_body'           => $about,
	'why_title'            => 'Why Choose Atmocare for Your Scent Diffuser',
	'why_text'             => 'We go beyond fragrance to transform everyday spaces into memorable environments through thoughtful scent experiences, personalised solutions and a commitment to quality.',
	'recipients_title'     => 'Scent Diffusers in Dubai Hotels, Offices &',
	'recipients_highlight' => 'Commercial Spaces',
	'recipients_text'      => 'We provide professional scent diffusion solutions for hotels, offices, gyms, retail stores and other commercial spaces in Dubai, using customised fragrances and advanced diffusers to create inviting environments and enhance customer experiences.',
	'blog_title'           => 'Expert Insights on Scent Marketing & Fragrance Solutions',
	'blog_button'          => array( 'title' => 'Explore All Articles' ) + $blog,
	'faq_title'            => 'Frequently Asked Questions',
	'faq_text'             => 'Quick answers on sizes, oils and business contracts.',
	'cta_title'            => 'Find the Right Solutions for Your Space',
	'cta_text'             => "Discover Atmocare's range of fragrance, scenting, hygiene and industrial solutions, or connect with our Dubai team for expert recommendations tailored to your needs.",
) as $name => $value ) {
	$set( "field_atmo_home_$name", $value, $home );
}
if ( ! get_field( 'faq_items', $home ) ) { // Later edits to the questions are kept.
	update_field( 'field_atmo_home_faq_items', array_map( static fn( $q, $a ) => array( 'question' => $q, 'answer' => $a ), array_keys( $faq ), $faq ), $home );
	WP_CLI::log( "$home: faq_items" );
	++$changed;
}

$set( 'field_atmo_shared_testimonials_title', 'What Our Clients Say', 'option' );
$set( 'field_atmo_shared_testimonials_text', 'See why businesses choose Atmocare for exceptional fragrance experiences, quality scenting solutions and dependable services.', 'option' );
$set( 'field_atmo_shared_clients_title', 'Trusted by Leading Brands Across the UAE', 'option' );

foreach ( array(
	'scent-solutions' => array( 'Scent Diffuser Machines in Dubai, UAE', "Explore Atmocare's range of scent diffusers, aromatic oils, candles and reed diffusers for homes, hotels, offices and commercial spaces across the UAE.", 'Explore All Scent Solutions' ),
	'aromatic-oils'   => array( 'Aroma Diffuser Oils in Dubai, UAE', "Explore Atmocare's collection of premium fragrance oils suitable for home and commercial scent diffuser machines.", 'Shop All Aroma Oils' ),
	'home-fragrance'  => array( 'Home Fragrance in Dubai: Candles and Fabric Sprays', "Discover Atmocare's scented candles and fabric sprays to bring refreshing fragrances to your home.", 'Shop All Home Fragrance' ),
	'car-fragrance'   => array( 'Car Fragrance and Car Diffusers in UAE', "Explore Atmocare's car diffusers and fragrance mists to keep your vehicle fresh with pleasant, long-lasting fragrances.", 'Shop All Car Fragrance' ),
	'perfumes'        => array( 'Premium Perfumes in Dubai, UAE', "Explore Atmocare's collection of premium fragrances, crafted to suit different preferences and occasions.", 'Shop All Perfumes' ),
) as $slug => list( $h1, $text, $h2 ) ) {
	$term = get_term_by( 'slug', $slug, 'product_cat' ) ?: WP_CLI::error( "Category not found: $slug" );
	$set( 'field_atmo_pcat_banner_title', $h1, "term_$term->term_id" );
	$set( 'field_atmo_pcat_banner_text', $text, "term_$term->term_id" );
	$set( 'field_atmo_pcat_list_title', $h2, "term_$term->term_id" );
}

// Perfumes stays out of the menu, search engines and the site search until it has real products.
$set( 'field_atmo_pcat_menu_visible', 0, "term_$term->term_id" );
if ( class_exists( 'WPSEO_Taxonomy_Meta' ) && 'noindex' !== WPSEO_Taxonomy_Meta::get_term_meta( $term->term_id, 'product_cat', 'noindex' ) ) {
	WPSEO_Taxonomy_Meta::set_value( $term->term_id, 'product_cat', 'noindex', 'noindex' );
	YoastSEO()->classes->get( \Yoast\WP\SEO\Builders\Indexable_Builder::class )->build_for_id_and_type( $term->term_id, 'term', YoastSEO()->classes->get( \Yoast\WP\SEO\Repositories\Indexable_Repository::class )->find_by_id_and_type( $term->term_id, 'term' ) );
	WP_CLI::log( 'Perfumes category: noindex' );
	++$changed;
}
$perfume = wc_get_product( $product( 'perfumes' ) );
if ( 'catalog' !== $perfume->get_catalog_visibility() ) {
	$perfume->set_catalog_visibility( 'catalog' );
	$perfume->save();
	WP_CLI::log( 'Perfumes product: not in site search' );
	++$changed;
}
if ( class_exists( 'WPSEO_Meta' ) && '1' !== get_post_meta( $perfume->get_id(), '_yoast_wpseo_meta-robots-noindex', true ) ) {
	WPSEO_Meta::set_value( 'meta-robots-noindex', '1', $perfume->get_id() );
	YoastSEO()->classes->get( \Yoast\WP\SEO\Builders\Indexable_Builder::class )->build_for_id_and_type( $perfume->get_id(), 'post', YoastSEO()->classes->get( \Yoast\WP\SEO\Repositories\Indexable_Repository::class )->find_by_id_and_type( $perfume->get_id(), 'post' ) );
	WP_CLI::log( 'Perfumes product: noindex' );
	++$changed;
}

delete_transient( 'atmocare_mega_menu' );
do_action( 'cache_enabler_clear_complete_cache' );
WP_CLI::success( "$changed fields changed." );
