<?php
/**
 * Abdul Wasay M. Portfolio — theme functions.
 *
 * One-page portfolio: Portfolio Details settings, SEO Enquiries inbox,
 * contact form handler, SEO meta/schema. No jQuery, vanilla JS only.
 *
 * @package Abdul_Wasay_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AWP_VERSION', '7.0.43' );
define( 'AWP_OPTION', 'awp_portfolio_details' );

/* -------------------------------------------------------------------------
 * Theme setup + assets
 * ---------------------------------------------------------------------- */

add_action( 'after_setup_theme', 'awp_setup' );
function awp_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo' );
}

add_action( 'wp_enqueue_scripts', 'awp_enqueue_assets' );
function awp_enqueue_assets() {
	$fonts = 'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;0,800;0,900;1,600&family=Inter:wght@400;500;600;700;800&display=swap';
	wp_enqueue_style( 'awp-fonts', $fonts, array(), null );
	wp_enqueue_style(
		'awp-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'awp-fonts' ),
		AWP_VERSION
	);
	wp_enqueue_script(
		'awp-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		AWP_VERSION,
		true
	);
	if ( function_exists( 'wp_script_add_data' ) ) {
		wp_script_add_data( 'awp-main', 'defer', true );
	}
}

/* -------------------------------------------------------------------------
 * Portfolio Details options
 * ---------------------------------------------------------------------- */

function awp_defaults() {
	return array(
		'email'         => 'wasaymughal5502@gmail.com',
		'whatsapp'      => '+923137605503',
		'location'      => 'Islamabad, Pakistan',
		'availability'  => 'Available for new projects',
		'cv_url'        => '',
		'projects_list' => "CoreBIM | Islamabad | corebim.co | https://corebim.co\nDesi Pakwaan | Adelaide | desipakwaan.com.au | https://desipakwaan.com.au\nCanadian Home Care Agency | Canada | forevercared4services.ca | https://forevercared4services.ca\nRoyal Rest | Canada | royalrest.ca | https://royalrest.ca | royal-rest.webp\nQuickSumHub | Global | quicksumhub.com | https://quicksumhub.com\nThe UK Magazine | United Kingdom | theukmagazine.com | https://theukmagazine.com\nMerit Chemical | Pakistan | meritchemical.com | https://meritchemical.com",
		'linkedin'      => 'https://www.linkedin.com/in/wasaymughal92',
		'instagram'     => '',
		'facebook'      => 'https://www.facebook.com/people/Abdul-Wasay-Mughal/pfbid0FaJaUcUNxHkJqZLJ9AYa6EBpJWMpWHeuM8NkgUHFhfazjzsWymztTGGyBbm3AmFbl/',
		'tiktok'        => '',
		'youtube'       => '',
		'behance'       => '',
		'x'             => '',
		'github'        => '',
		'service_img_1' => '',
		'service_img_2' => '',
		'service_img_3' => '',
		'service_img_4' => '',
		'work_img_1'    => '',
		'work_img_2'    => '',
		'work_img_3'    => '',
		'work_img_4'    => '',
		't1_name'       => '',
		't1_role'       => '',
		't1_text'       => '',
		't2_name'       => '',
		't2_role'       => '',
		't2_text'       => '',
		't3_name'       => '',
		't3_role'       => '',
		't3_text'       => '',
	);
}

function awp_options() {
	$saved = get_option( AWP_OPTION, array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return array_merge( awp_defaults(), $saved );
}

function awp_opt( $key ) {
	$options = awp_options();
	return isset( $options[ $key ] ) ? $options[ $key ] : '';
}

/** WhatsApp link from the stored number (digits only). */
function awp_whatsapp_url() {
	$digits = preg_replace( '/\D+/', '', (string) awp_opt( 'whatsapp' ) );
	return $digits ? 'https://wa.me/' . $digits : '';
}

/** Filled testimonials only — the Reviews section stays hidden when empty. */
function awp_testimonials() {
	$items = array();
	for ( $i = 1; $i <= 3; $i++ ) {
		$name = trim( (string) awp_opt( 't' . $i . '_name' ) );
		$text = trim( (string) awp_opt( 't' . $i . '_text' ) );
		if ( '' !== $name && '' !== $text ) {
			$items[] = array(
				'name' => $name,
				'role' => trim( (string) awp_opt( 't' . $i . '_role' ) ),
				'text' => $text,
			);
		}
	}
	return $items;
}

/* -------------------------------------------------------------------------
 * Inline SVG icons (no external icon fonts)
 * ---------------------------------------------------------------------- */

function awp_icon( $name ) {
	$paths = array(
		'mail'      => '<path fill-rule="evenodd" d="M2 5a1 1 0 0 1 1-1h18a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V5Zm2.3 1L12 11.6 19.7 6H4.3ZM20 8.2l-7.4 5.3a1.4 1.4 0 0 1-1.2 0L4 8.2V18h16V8.2Z"/>',
		'instagram' => '<path d="M12 2.2c3.2 0 3.6 0 4.9.1 3.3.1 4.8 1.7 4.9 4.9.1 1.3.1 1.6.1 4.8s0 3.6-.1 4.8c-.1 3.2-1.7 4.8-4.9 4.9-1.3.1-1.6.1-4.9.1-3.2 0-3.6 0-4.8-.1-3.3-.1-4.8-1.7-4.9-4.9-.1-1.3-.1-1.6-.1-4.8s0-3.6.1-4.8C2.4 4 4 2.4 7.2 2.3 8.4 2.2 8.8 2.2 12 2.2Zm0 3.6a6.2 6.2 0 1 0 0 12.4 6.2 6.2 0 0 0 0-12.4Zm0 10.2a4 4 0 1 1 0-8 4 4 0 0 1 0 8Zm6.4-11.8a1.4 1.4 0 1 0 0 2.9 1.4 1.4 0 0 0 0-2.9Z"/>',
		'facebook'  => '<path d="M13.5 21v-7h2.4l.4-3h-2.8V9.1c0-.9.3-1.5 1.6-1.5h1.3V4.9c-.3 0-1.1-.1-2.1-.1-2.1 0-3.6 1.3-3.6 3.7V11H8.3v3h2.4v7h2.8Z"/>',
		'tiktok'    => '<path d="M16.6 3c.4 2.2 1.8 3.6 4.1 3.8v3c-1.6 0-3-.5-4.1-1.3v6.3a6.1 6.1 0 1 1-6.1-6.1c.3 0 .7 0 1 .1v3.2a3 3 0 1 0 2.1 2.8V3h3Z"/>',
		'youtube'   => '<path d="M23 12s0-3.3-.4-4.8a2.5 2.5 0 0 0-1.8-1.8C19.3 5 12 5 12 5s-7.3 0-8.8.4A2.5 2.5 0 0 0 1.4 7.2C1 8.7 1 12 1 12s0 3.3.4 4.8c.2.9.9 1.6 1.8 1.8C4.7 19 12 19 12 19s7.3 0 8.8-.4a2.5 2.5 0 0 0 1.8-1.8c.4-1.5.4-4.8.4-4.8ZM9.8 15.5v-7l6 3.5-6 3.5Z"/>',
		'arrow'     => '<path d="M5 12h13.2l-4.6-4.6L15 6l7 6-7 6-1.4-1.4 4.6-4.6H5v-2Z" transform="translate(-1 0)"/>',
		'arrow-up'  => '<path d="M12 5l7 7-1.4 1.4L13 8.8V20h-2V8.8l-4.6 4.6L5 12l7-7Z"/>',
		'check'     => '<path d="m9.6 15.6-3.9-3.9L4.3 13.1l5.3 5.3L19.7 8.3 18.3 6.9l-8.7 8.7Z"/>',
		'star'      => '<path d="m12 2.6 2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.5l-5.9 3.1 1.2-6.5L2.5 9.5l6.6-.9 2.9-6Z"/>',
		'sun'       => '<path d="M12 17a5 5 0 1 1 0-10 5 5 0 0 1 0 10Zm0-15 1.2 3.2h-2.4L12 2Zm0 20-1.2-3.2h2.4L12 22ZM2 12l3.2-1.2v2.4L2 12Zm20 0-3.2 1.2v-2.4L22 12ZM4.9 4.9l3 1.5-1.7 1.7-1.3-3.2Zm14.2 14.2-3-1.5 1.7-1.7 1.3 3.2Zm0-14.2-1.3 3.2-1.7-1.7 3-1.5ZM4.9 19.1l1.3-3.2 1.7 1.7-3 1.5Z"/>',
		'moon'      => '<path d="M20.6 14.2A8.6 8.6 0 0 1 9.8 3.4a.7.7 0 0 0-.9-.9 10 10 0 1 0 12.6 12.6.7.7 0 0 0-.9-.9Z"/>',
		'menu'      => '<path d="M3 6h18v2H3V6Zm0 5h18v2H3v-2Zm0 5h18v2H3v-2Z"/>',
		'close'     => '<path d="m6.4 5 5.6 5.6L17.6 5 19 6.4 13.4 12l5.6 5.6-1.4 1.4-5.6-5.6-5.6 5.6L5 17.6 10.6 12 5 6.4 6.4 5Z"/>',
		'pin'       => '<path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/>',
		'clock'     => '<path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm1 10.6 4.2 2.5-.8 1.3L11 13.5V7h2v5.6Z"/>',
		'phone'     => '<path d="M6.6 10.8a15.9 15.9 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.2.4 2.4.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1l-2.3 2.2Z"/>',
		'globe'     => '<path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm7.9 6h-3.4a15.6 15.6 0 0 0-1.3-3.3A8 8 0 0 1 19.9 8ZM12 4.1c.9 1.2 1.7 2.5 2.2 3.9H9.8c.5-1.4 1.3-2.7 2.2-3.9ZM4.1 8a8 8 0 0 1 4.7-3.3C8.3 5.7 7.9 6.8 7.5 8H4.1Zm-.1 2h2.9a16.4 16.4 0 0 0 0 4H4a8 8 0 0 1 0-4Zm.1 6h3.4c.4 1.2.8 2.3 1.3 3.3A8 8 0 0 1 4.1 16Zm5.7 0h4.4c-.5 1.4-1.3 2.7-2.2 3.9-.9-1.2-1.7-2.5-2.2-3.9Zm6.7 0h3.4a8 8 0 0 1-4.7 3.3c.5-1 .9-2.1 1.3-3.3Zm.6-2a16.4 16.4 0 0 0 0-4h2.9a8 8 0 0 1 0 4h-2.9Zm-7.6 0a14.4 14.4 0 0 1 0-4h4.9a14.4 14.4 0 0 1 0 4H9.5Z"/>',
		'code'      => '<path d="m8.7 6.3-5 5.7 5 5.7 1.5-1.3L6.4 12l3.8-4.4-1.5-1.3Zm6.6 0-1.5 1.3 3.8 4.4-3.8 4.4 1.5 1.3 5-5.7-5-5.7Z"/>',
		'cart'      => '<path d="M7 18a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm10 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4ZM3 2h3l2.6 12.4A2 2 0 0 0 10.6 16H18a2 2 0 0 0 2-1.6L21.6 7H6.2L5.7 4.4A1 1 0 0 0 4.7 3.6H3V2Z"/>',
		'gauge'     => '<path d="M12 4a9 9 0 0 1 9 9h-2a7 7 0 1 0-14 0H3a9 9 0 0 1 9-9Zm1.7 5.3 4.8-3.1-3.4 4.6A2.6 2.6 0 1 1 11 13.6c0-.6.2-1.1.6-1.5l2.1-2.8Z"/>',
		'search'    => '<path d="M10 2a8 8 0 1 0 4.9 14.3l5 5 1.4-1.4-5-5A8 8 0 0 0 10 2Zm0 2a6 6 0 1 1 0 12 6 6 0 0 1 0-12Z"/>',
		'layers'    => '<path d="m12 3 10 5-10 5L2 8l10-5Zm-8.5 9.5L12 17l8.5-4.5L22 14l-10 5-10-5 1.5-1.5Z"/>',
		'wrench'    => '<path d="M21 6.5a5.5 5.5 0 0 1-7.3 5.2L7 18.4a2.1 2.1 0 0 1-3-3l6.7-6.7A5.5 5.5 0 0 1 15.9 1.4l-2.8 2.8 2.4 2.4 2.8-2.8c1.6 1 2.7 1.6 2.7 2.7Z"/>',
	);
	if ( 'facebook' === $name ) {
		return '<img class="wa-logo-img logo-for-dark" src="https://cdn.simpleicons.org/facebook/f6e3d5" alt="" width="26" height="26"><img class="wa-logo-img logo-for-light" src="https://cdn.simpleicons.org/facebook/2a100d" alt="" width="26" height="26">';
	}
	if ( 'whatsapp' === $name ) {
		return '<img class="wa-logo-img logo-for-dark" src="https://cdn.simpleicons.org/whatsapp/f6e3d5" alt="" width="26" height="26"><img class="wa-logo-img logo-for-light" src="https://cdn.simpleicons.org/whatsapp/2a100d" alt="" width="26" height="26">';
	}
	$outline_icons = array(
		'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4.2"/><circle cx="17.3" cy="6.7" r="1.15" fill="currentColor" stroke="none"/>',
		'facebook'  => '<rect x="3" y="3" width="18" height="18" rx="4"/><path d="M15.5 21v-6.2h2.1l.3-2.4h-2.4V10.8c0-.7.2-1.2 1.2-1.2h1.3V7.4c-.2 0-1-.1-1.9-.1-1.9 0-3.2 1.2-3.2 3.3v1.8H10.8v2.4h2.1V21"/>',
		'whatsapp'  => '<path d="M12 3.5a8.3 8.3 0 0 0-7.1 12.6L3.6 20.4l4.4-1.3A8.3 8.3 0 1 0 12 3.5Z"/><path d="M9.2 8.6c.2-.5.5-.5.8-.5h.6c.2 0 .4 0 .6.5l.8 1.9c.1.2 0 .4-.1.6l-.6.7c.6 1.2 1.6 2.2 2.9 2.8l.7-.7c.2-.2.4-.2.6-.1l1.9.9c.4.2.4.4.4.6-.1.9-.8 1.7-1.7 1.8-3.9.4-8.2-3.7-8-7.7 0-.4.1-.8.4-1.1Z" fill="currentColor" stroke="none"/>',
	);
	if ( isset( $outline_icons[ $name ] ) ) {
		return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $outline_icons[ $name ] . '</svg>';
	}
	if ( ! isset( $paths[ $name ] ) ) {
		$text_icons = array( 'behance' => 'Bē', 'x' => '𝕏', 'github' => 'GH', 'linkedin' => 'in' );
		if ( isset( $text_icons[ $name ] ) ) {
			return '<span class="social-text-icon" aria-hidden="true">' . $text_icons[ $name ] . '</span>';
		}
		return '';
	}
	return '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/** Social links that are actually filled in (blank stays hidden). */
function awp_social_links() {
	$links    = array();
	$networks = array(
		'instagram' => 'Instagram',
		'facebook'  => 'Facebook',
	);
	foreach ( $networks as $key => $label ) {
		$url = trim( (string) awp_opt( $key ) );
		if ( '' !== $url ) {
			$links[] = array( 'icon' => $key, 'label' => $label, 'url' => $url );
		}
	}
	$wa = awp_whatsapp_url();
	if ( $wa ) {
		$links[] = array( 'icon' => 'whatsapp', 'label' => 'WhatsApp', 'url' => $wa );
	}
	$networks = array(
		'linkedin' => 'LinkedIn',
		'behance'  => 'Behance',
		'tiktok'   => 'TikTok',
		'youtube'  => 'YouTube',
		'x'        => 'X (Twitter)',
		'github'   => 'GitHub',
	);
	foreach ( $networks as $key => $label ) {
		$url = trim( (string) awp_opt( $key ) );
		if ( '' !== $url ) {
			$links[] = array( 'icon' => $key, 'label' => $label, 'url' => $url );
		}
	}
	$email = trim( (string) awp_opt( 'email' ) );
	if ( $email ) {
		$links[] = array( 'icon' => 'mail', 'label' => 'Email', 'url' => 'mailto:' . $email );
	}
	return $links;
}

/* -------------------------------------------------------------------------
 * SEO: title, meta, Open Graph, schema, favicon
 * Temporary domain — noindex until the final domain is connected.
 * ---------------------------------------------------------------------- */

add_filter( 'pre_get_document_title', 'awp_document_title' );
function awp_document_title( $title ) {
	if ( defined( 'WPSEO_VERSION' ) ) {
		return $title;
	}
	if ( is_front_page() || is_home() ) {
		return 'SEO Services Islamabad | SEO Expert in Islamabad - Abdul Wasay M.';
	}
	return $title;
}

add_action( 'wp_head', 'awp_head_meta', 1 );
function awp_head_meta() {
	$description = 'SEO services Islamabad by Abdul Wasay M., a website designer in Islamabad and WordPress developer. Local SEO, technical SEO, audits and fast WordPress websites that rank.';
	$url         = home_url( '/' );
	$image       = get_template_directory_uri() . '/assets/images/abdul-wasay-cartoon.webp';
	$icon        = get_template_directory_uri() . '/assets/logo/logo-icon.svg';

	if ( ! defined( 'WPSEO_VERSION' ) ) {
		echo '<meta name="robots" content="noindex,nofollow">' . "\n";
	}
	if ( ! defined( 'WPSEO_VERSION' ) ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	}
	echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( $icon ) . '">' . "\n";
	if ( ! defined( 'WPSEO_VERSION' ) ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "
";
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="theme-color" content="#24110F">' . "\n";

	$same_as = array();
	foreach ( array( 'linkedin', 'instagram', 'facebook', 'tiktok', 'youtube', 'behance', 'x', 'github' ) as $key ) {
		$social = trim( (string) awp_opt( $key ) );
		if ( '' !== $social ) {
			$same_as[] = $social;
		}
	}

	$person = array(
		'@type'      => 'Person',
		'@id'        => $url . '#person',
		'name'       => 'Abdul Wasay M.',
		'jobTitle'   => 'WordPress Developer & Local SEO Expert',
		'email'      => 'mailto:' . awp_opt( 'email' ),
		'telephone'  => awp_opt( 'whatsapp' ),
		'url'        => $url,
		'image'      => $image,
		'address'    => array(
			'@type'           => 'PostalAddress',
			'addressLocality' => 'Islamabad',
			'addressCountry'  => 'PK',
		),
		'knowsAbout' => array(
			'WordPress', 'Elementor', 'WooCommerce', 'HTML', 'CSS', 'Local SEO',
			'Keyword Research', 'Technical SEO', 'On-Page SEO', 'SEO Audits',
			'Website Speed Optimization', 'Core Web Vitals', 'Responsive Web Design',
			'Google Business Profile Optimization',
		),
		'alumniOf'   => array(
			array( '@type' => 'EducationalOrganization', 'name' => 'Superior Group of Colleges, Gujrat' ),
			array( '@type' => 'EducationalOrganization', 'name' => 'iSkills, Pakistan' ),
		),
	);
	if ( $same_as ) {
		$person['sameAs'] = $same_as;
	}

	$schema = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			$person,
			array(
				'@type'     => 'WebSite',
				'@id'       => $url . '#website',
				'url'       => $url,
				'name'      => 'Abdul Wasay M. — WordPress Developer & Local SEO Expert',
				'publisher' => array( '@id' => $url . '#person' ),
				'inLanguage' => 'en',
			),
		),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}

/* -------------------------------------------------------------------------
 * SEO Enquiries custom post type (contact form inbox)
 * ---------------------------------------------------------------------- */

add_action( 'init', 'awp_register_enquiries' );
function awp_register_enquiries() {
	register_post_type(
		'seo_enquiry',
		array(
			'labels'          => array(
				'name'          => 'SEO Enquiries',
				'singular_name' => 'SEO Enquiry',
				'menu_name'     => 'SEO Enquiries',
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_icon'       => 'dashicons-email-alt',
			'menu_position'   => 26,
			'supports'        => array( 'title', 'editor' ),
			'capability_type' => 'post',
			'map_meta_cap'    => true,
		)
	);
}

add_action( 'admin_post_awp_contact', 'awp_handle_contact' );
add_action( 'admin_post_nopriv_awp_contact', 'awp_handle_contact' );
function awp_handle_contact() {
	$redirect = home_url( '/' );

	if ( ! isset( $_POST['awp_contact_nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['awp_contact_nonce'] ) ), 'awp_contact' ) ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'error', $redirect ) . '#contact' );
		exit;
	}

	// Honeypot: bots fill the hidden field, humans never see it.
	if ( ! empty( $_POST['awp_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'sent', $redirect ) . '#contact' );
		exit;
	}

	$name     = isset( $_POST['awp_name'] ) ? sanitize_text_field( wp_unslash( $_POST['awp_name'] ) ) : '';
	$email    = isset( $_POST['awp_email'] ) ? sanitize_email( wp_unslash( $_POST['awp_email'] ) ) : '';
	$whatsapp = isset( $_POST['awp_whatsapp'] ) ? sanitize_text_field( wp_unslash( $_POST['awp_whatsapp'] ) ) : '';
	$service  = isset( $_POST['awp_service'] ) ? sanitize_text_field( wp_unslash( $_POST['awp_service'] ) ) : '';
	$timeline = isset( $_POST['awp_timeline'] ) ? sanitize_text_field( wp_unslash( $_POST['awp_timeline'] ) ) : '';
	$message  = isset( $_POST['awp_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['awp_message'] ) ) : '';

	if ( '' === $name || ! is_email( $email ) || '' === $message ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'error', $redirect ) . '#contact' );
		exit;
	}

	$body = "Name: {$name}\nEmail: {$email}\nWhatsApp: {$whatsapp}\nService: {$service}\nTimeline: {$timeline}\n\nMessage:\n{$message}";

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'seo_enquiry',
			'post_status'  => 'private',
			'post_title'   => sprintf( '%s — %s', $name, $service ? $service : 'Website enquiry' ),
			'post_content' => $body,
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		wp_safe_redirect( add_query_arg( 'enquiry', 'error', $redirect ) . '#contact' );
		exit;
	}

	update_post_meta( $post_id, '_awp_email', $email );
	update_post_meta( $post_id, '_awp_whatsapp', $whatsapp );
	update_post_meta( $post_id, '_awp_service', $service );
	update_post_meta( $post_id, '_awp_timeline', $timeline );

	// Mail is a bonus; the enquiry is already saved in wp-admin.
	$to = awp_opt( 'email' );
	if ( is_email( $to ) ) {
		wp_mail(
			$to,
			'New portfolio enquiry from ' . $name,
			$body,
			array( 'From: Abdul Wasay M. Portfolio <wordpress@' . wp_parse_url( home_url(), PHP_URL_HOST ) . '>', 'Reply-To: ' . $name . ' <' . $email . '>' )
		);
	}

	wp_safe_redirect( add_query_arg( 'enquiry', 'sent', $redirect ) . '#contact' );
	exit;
}

/* -------------------------------------------------------------------------
 * Admin: Portfolio Details settings page
 * ---------------------------------------------------------------------- */

add_action( 'admin_menu', 'awp_admin_menu' );
function awp_admin_menu() {
	add_menu_page(
		'Portfolio Details',
		'Portfolio Details',
		'manage_options',
		'awp-portfolio-details',
		'awp_render_settings_page',
		'dashicons-id-alt',
		27
	);
}

add_action( 'admin_post_awp_save_details', 'awp_save_details' );
function awp_save_details() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'abdul-wasay-portfolio' ) );
	}
	check_admin_referer( 'awp_save_details' );

	$url_fields  = array(
		'cv_url', 'linkedin', 'instagram', 'facebook', 'tiktok', 'youtube', 'behance', 'x', 'github',
		'service_img_1', 'service_img_2', 'service_img_3', 'service_img_4',
		'work_img_1', 'work_img_2', 'work_img_3', 'work_img_4',
	);
	$text_fields = array(
		'whatsapp', 'location', 'availability',
		't1_name', 't1_role', 't2_name', 't2_role', 't3_name', 't3_role',
	);
	$area_fields = array( 't1_text', 't2_text', 't3_text', 'projects_list' );

	$options = awp_defaults();
	foreach ( $url_fields as $field ) {
		$options[ $field ] = isset( $_POST[ $field ] ) ? esc_url_raw( wp_unslash( $_POST[ $field ] ) ) : '';
	}
	foreach ( $text_fields as $field ) {
		$options[ $field ] = isset( $_POST[ $field ] ) ? sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) : '';
	}
	foreach ( $area_fields as $field ) {
		$options[ $field ] = isset( $_POST[ $field ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $field ] ) ) : '';
	}
	$options['email'] = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : awp_defaults()['email'];

	update_option( AWP_OPTION, $options );

	wp_safe_redirect( add_query_arg( array( 'page' => 'awp-portfolio-details', 'updated' => '1' ), admin_url( 'admin.php' ) ) );
	exit;
}

function awp_field_row( $key, $label, $type = 'text', $hint = '' ) {
	$value = awp_opt( $key );
	echo '<tr><th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>';
	if ( 'textarea' === $type ) {
		echo '<textarea id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" rows="4" class="large-text">' . esc_textarea( $value ) . '</textarea>';
	} else {
		echo '<input type="' . esc_attr( $type ) . '" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" class="regular-text">';
	}
	if ( $hint ) {
		echo '<p class="description">' . esc_html( $hint ) . '</p>';
	}
	echo '</td></tr>';
}

function awp_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1>Portfolio Details</h1>
		<p>Fill only what is real. Anything left blank stays hidden on the site — social icons, the Download CV button, service/work images and the whole Reviews section.</p>
		<?php if ( isset( $_GET['updated'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible"><p>Portfolio details saved.</p></div>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="awp_save_details">
			<?php wp_nonce_field( 'awp_save_details' ); ?>

			<h2>Contact basics</h2>
			<table class="form-table" role="presentation">
				<?php
				awp_field_row( 'email', 'Public email', 'email', 'Shown on the site; contact form enquiries are also mailed here.' );
				awp_field_row( 'whatsapp', 'WhatsApp / phone', 'text', 'With country code, e.g. +923137605503.' );
				awp_field_row( 'location', 'Location' );
				awp_field_row( 'availability', 'Availability line' );
				awp_field_row( 'cv_url', 'CV file URL', 'url', 'Upload the CV in Media and paste its URL. Blank hides the Download CV button.' );
				?>
			</table>

			<h2>Social profiles (blank = hidden)</h2>
			<table class="form-table" role="presentation">
				<?php
				awp_field_row( 'linkedin', 'LinkedIn URL', 'url' );
				awp_field_row( 'instagram', 'Instagram URL', 'url' );
				awp_field_row( 'facebook', 'Facebook URL', 'url' );
				awp_field_row( 'tiktok', 'TikTok URL', 'url' );
				awp_field_row( 'youtube', 'YouTube URL', 'url' );
				awp_field_row( 'behance', 'Behance URL', 'url' );
				awp_field_row( 'x', 'X (Twitter) URL', 'url' );
				awp_field_row( 'github', 'GitHub URL', 'url' );
				?>
			</table>

			<h2>Projects (one per line)</h2>
			<p>Format: Name | Place | Domain | URL | Image URL (optional). New lines appear on the All Works page automatically; the first 3 show on the homepage.</p>
			<table class="form-table" role="presentation">
				<?php awp_field_row( 'projects_list', 'All projects', 'textarea' ); ?>
			</table>

			<h2>Service images (blank = gradient tile)</h2>
			<table class="form-table" role="presentation">
				<?php
				awp_field_row( 'service_img_1', 'WordPress Development image URL', 'url' );
				awp_field_row( 'service_img_2', 'Local SEO image URL', 'url' );
				awp_field_row( 'service_img_3', 'Technical & On-Page SEO image URL', 'url' );
				awp_field_row( 'service_img_4', 'Speed & Core Web Vitals image URL', 'url' );
				?>
			</table>

			<h2>Work images (blank = gradient tile)</h2>
			<table class="form-table" role="presentation">
				<?php
				awp_field_row( 'work_img_1', 'CoreBIM image URL', 'url' );
				awp_field_row( 'work_img_2', 'Desi Pakwaan image URL', 'url' );
				awp_field_row( 'work_img_3', 'Canadian Home Care image URL', 'url' );
				awp_field_row( 'work_img_4', 'Royal Rest image URL', 'url' );
				?>
			</table>

			<h2>Testimonials (Reviews section appears only when filled)</h2>
			<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
				<h3>Review <?php echo esc_html( $i ); ?></h3>
				<table class="form-table" role="presentation">
					<?php
					awp_field_row( 't' . $i . '_name', 'Client name' );
					awp_field_row( 't' . $i . '_role', 'Role / business' );
					awp_field_row( 't' . $i . '_text', 'Review text', 'textarea' );
					?>
				</table>
			<?php endfor; ?>

			<?php submit_button( 'Save Portfolio Details' ); ?>
		</form>
	</div>
	<?php
}

function awp_projects_list() {
	$lines = preg_split( '/\r\n|\r|\n/', (string) awp_opt( 'projects_list' ) );
	$projects = array();
	foreach ( $lines as $line ) {
		$parts = array_map( 'trim', explode( '|', $line ) );
		if ( count( $parts ) < 4 || ! $parts[0] || ! $parts[3] ) {
			continue;
		}
		$projects[] = array(
			'name'   => $parts[0],
			'place'  => $parts[1],
			'domain' => $parts[2],
			'url'    => $parts[3],
			'img'    => isset( $parts[4] ) ? $parts[4] : '',
		);
	}
	return $projects;
}
