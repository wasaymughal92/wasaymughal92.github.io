<?php
/**
 * Header — preloader + floating pill navigation.
 *
 * @package Abdul_Wasay_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$awp_logo_dark  = get_template_directory_uri() . '/assets/logo/logo-dark-mode.svg?v=7.0.43';
$awp_logo_light = get_template_directory_uri() . '/assets/logo/logo-light-mode.svg?v=7.0.43';
$awp_logo_icon  = get_template_directory_uri() . '/assets/logo/logo-icon.svg?v=7.0.43';
$awp_cv_url     = trim( (string) awp_opt( 'cv_url' ) );
$awp_nav        = array(
	'home'     => 'Home',
	'about'    => 'About',
	'services' => 'Services',
	'clients'  => 'Clients',
	'works'    => 'Works',
);
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> data-theme="dark">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>
/* Apply saved theme before first paint to avoid a flash. */
(function () {
	try {
		var saved = window.localStorage.getItem('awp-theme');
		if (saved === 'light' || saved === 'dark') {
			document.documentElement.setAttribute('data-theme', saved);
		}
	} catch (e) {}
})();
</script>
<?php wp_head(); ?>
</head>
<body <?php body_class( 'awp-loading' ); ?>>
<?php wp_body_open(); ?>

<div class="preloader" id="preloader" aria-hidden="true">
	<img class="preloader-logo" src="<?php echo esc_url( $awp_logo_icon ); ?>" alt="" width="96" height="96">
	<span class="preloader-name">Abdul Wasay M.</span>
</div>

<header class="site-header" id="site-header">
	<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Abdul Wasay M. — home">
		<img class="brand-logo logo-for-dark" src="<?php echo esc_url( $awp_logo_dark ); ?>" alt="Abdul Wasay M. — WordPress and Local SEO Specialist" width="180" height="46">
		<img class="brand-logo logo-for-light" src="<?php echo esc_url( $awp_logo_light ); ?>" alt="" aria-hidden="true" width="180" height="46">
	</a>

	<nav class="main-nav" id="main-nav" aria-label="Primary">
		<?php foreach ( $awp_nav as $awp_id => $awp_label ) : ?>
			<a class="nav-link<?php echo 'home' === $awp_id ? ' is-active' : ''; ?>" href="<?php echo esc_url( home_url( 'works' === $awp_id ? '/all-works/' : ( 'home' === $awp_id ? '/' : '/#' . $awp_id ) ) ); ?>" data-spy="<?php echo esc_attr( $awp_id ); ?>"><?php echo esc_html( $awp_label ); ?></a>
		<?php endforeach; ?>
	</nav>

	<div class="header-actions">
		<button class="theme-toggle" id="theme-toggle" type="button" aria-label="Switch to light mode">
			<span class="icon-sun"><?php echo awp_icon( 'sun' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
			<span class="icon-moon"><?php echo awp_icon( 'moon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
		</button>
		<a class="btn btn-cream btn-cv btn-contact-header" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Contact</a>
		<button class="menu-toggle" id="menu-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="main-nav">
			<span class="icon-menu"><?php echo awp_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
			<span class="icon-close"><?php echo awp_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
		</button>
	</div>
</header>
