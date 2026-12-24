<?php
/**
 * Footer — 3 columns, bottom bar, floating chat + back-to-top.
 *
 * @package Abdul_Wasay_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$awp_logo_dark  = get_template_directory_uri() . '/assets/logo/logo-dark-mode.svg?v=7.0.43';
$awp_logo_light = get_template_directory_uri() . '/assets/logo/logo-light-mode.svg?v=7.0.43';
$awp_socials    = awp_social_links();
$awp_wa_url     = awp_whatsapp_url();
?>
<footer class="site-footer">
	<div class="wrap footer-grid">
		<div class="footer-brand reveal">
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Abdul Wasay M. — back to top">
				<img class="brand-logo logo-for-dark" src="<?php echo esc_url( $awp_logo_dark ); ?>" alt="Abdul Wasay M. — WordPress and Local SEO Specialist" width="200" height="51" loading="lazy">
				<img class="brand-logo logo-for-light" src="<?php echo esc_url( $awp_logo_light ); ?>" alt="" aria-hidden="true" width="200" height="51" loading="lazy">
			</a>
			<p>WordPress Developer &amp; Local SEO Expert building responsive, fast and search-friendly websites since 2024.</p>
			<?php if ( $awp_socials ) : ?>
				<div class="social-row">
					<?php foreach ( $awp_socials as $awp_social ) : ?>
						<a class="social-circle" href="<?php echo esc_url( $awp_social['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $awp_social['label'] ); ?>">
							<?php echo awp_icon( $awp_social['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<nav class="footer-col reveal" style="--d:.1s" aria-label="Footer">
			<h3>Browse</h3>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
			<a href="#about">About</a>
			<a href="#services">Services</a>
			<a href="#clients">Clients</a>
			<a href="<?php echo esc_url( home_url( '/all-works/' ) ); ?>">Works</a>
			<a href="#contact">Contact</a>
			<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a>
			<a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>">Terms</a>
		</nav>

		<div class="footer-col reveal" style="--d:.2s">
			<h3>Get in touch</h3>
			<a class="footer-contact" href="mailto:<?php echo esc_attr( awp_opt( 'email' ) ); ?>">
				<?php echo awp_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
				<span><?php echo esc_html( awp_opt( 'email' ) ); ?></span>
			</a>
			<?php if ( $awp_wa_url ) : ?>
				<a class="footer-contact" href="<?php echo esc_url( $awp_wa_url ); ?>" target="_blank" rel="noopener">
					<?php echo awp_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
					<span><?php echo esc_html( awp_opt( 'whatsapp' ) ); ?></span>
				</a>
			<?php endif; ?>
			<span class="footer-contact">
				<?php echo awp_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
				<span><?php echo esc_html( awp_opt( 'location' ) ); ?></span>
			</span>
			<span class="footer-contact">
				<?php echo awp_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
				<span><?php echo esc_html( awp_opt( 'availability' ) ); ?></span>
			</span>
		</div>
	</div>

	<div class="footer-bottom">
		<div class="wrap footer-bottom-inner">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Abdul Wasay M. All rights reserved.</p>
		</div>
	</div>
</footer>

<?php if ( $awp_wa_url ) : ?>
	<a class="chat-float" href="<?php echo esc_url( $awp_wa_url ); ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
		<img class="chat-wa-logo" src="https://cdn.simpleicons.org/whatsapp/ffffff" alt="" width="34" height="34">
		<span class="chat-dot" aria-hidden="true"></span>
		<span class="chat-tooltip">Chat on WhatsApp</span>
	</a>
<?php endif; ?>


<?php wp_footer(); ?>
</body>
</html>
