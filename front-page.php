<?php
/**
 * Front page — one-page portfolio.
 *
 * Section order: Hero, About, Tools, Why me, Services, Clients,
 * Works, Reviews (only when testimonials are filled), Contact, CTA.
 *
 * @package Abdul_Wasay_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$awp_img       = get_template_directory_uri() . '/assets/images/';
$awp_socials   = awp_social_links();
$awp_wa_url    = awp_whatsapp_url();
$awp_reviews   = awp_testimonials();
$awp_enquiry   = isset( $_GET['enquiry'] ) ? sanitize_text_field( wp_unslash( $_GET['enquiry'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

$awp_marquee_items = array(
	'WordPress Developer', 'Local SEO Expert', 'WooCommerce', 'Technical SEO',
	'Google Business Profile', 'Core Web Vitals', 'Elementor', 'SEO Audits',
);

$awp_tools = array(
	array( 'logo' => 'https://cdn.simpleicons.org/wordpress', 'label' => 'WordPress' ),
	array( 'logo' => 'https://cdn.simpleicons.org/elementor', 'label' => 'Elementor' ),
	array( 'logo' => 'https://cdn.simpleicons.org/woocommerce', 'label' => 'WooCommerce', 'class' => 'tool-logo-wide' ),
	array( 'logo' => 'https://brandlogos.sgp1.digitaloceanspaces.com/svg/simple-icons/googlemybusiness.svg', 'label' => 'GMB', 'class' => 'tool-logo-mono' ),
	array( 'logo' => 'https://cdn.simpleicons.org/html5', 'label' => 'HTML / CSS' ),
	array( 'logo' => 'https://cdn.simpleicons.org/semrush', 'label' => 'Semrush' ),
	array( 'logo' => 'https://www.google.com/s2/favicons?domain=seranking.com&sz=128', 'label' => 'SE Ranking', 'class' => 'tool-logo-round' ),
	array( 'logo' => 'https://www.google.com/s2/favicons?domain=keywordseverywhere.com&sz=128', 'label' => 'KWS Everywhere', 'class' => 'tool-logo-round' ),
	array( 'logo' => 'https://cdn.simpleicons.org/googleanalytics', 'label' => 'Google Analytics' ),
);

$awp_why = array(
	array(
		'title' => 'Design and SEO together',
		'text'  => 'I build the website and optimize it for search at the same time, so design, speed and rankings grow together instead of fighting each other.',
	),
	array(
		'title' => 'Responsive, user-friendly builds',
		'text'  => 'Every WordPress site is responsive and easy to use on mobile, tablet and desktop, built with Elementor, HTML and CSS.',
	),
	array(
		'title' => 'Local SEO that gets found',
		'text'  => 'Keyword research, on-page and technical SEO, and Google Business Profile optimization so local customers can actually find your business.',
	),
	array(
		'title' => 'Speed and Core Web Vitals',
		'text'  => 'Website speed optimization is part of every project — fast pages rank better and keep visitors from leaving.',
	),
	array(
		'title' => 'Honest, practical work',
		'text'  => 'Hands-on experience since 2024, SEO since 2025, and current agency work as an SEO Intern at Euroshub, Rawalpindi.',
	),
);

$awp_services = array(
	array( 'icon' => 'globe', 'title' => 'WordPress', 'lines' => array( 'Responsive WordPress websites' ) ),
	array( 'icon' => 'layers', 'title' => 'Elementor', 'lines' => array( 'Drag-and-drop page builds' ) ),
	array( 'icon' => 'cart', 'title' => 'WooCommerce', 'lines' => array( 'Online stores that sell' ) ),
	array( 'icon' => 'code', 'title' => 'HTML', 'lines' => array( 'Clean, semantic markup' ) ),
	array( 'icon' => 'code', 'title' => 'CSS', 'lines' => array( 'Modern responsive styling' ) ),
	array( 'icon' => 'pin', 'title' => 'Local SEO', 'lines' => array( 'Rank in your city & area' ) ),
	array( 'icon' => 'search', 'title' => 'Keyword Research', 'lines' => array( 'Keywords buyers actually search' ) ),
	array( 'icon' => 'wrench', 'title' => 'Technical SEO', 'lines' => array( 'Crawl, index & structure fixes' ) ),
	array( 'icon' => 'check', 'title' => 'On-Page SEO', 'lines' => array( 'Titles, content & internal links' ) ),
	array( 'icon' => 'search', 'title' => 'SEO Audits', 'lines' => array( 'Full site health checks' ) ),
	array( 'icon' => 'gauge', 'title' => 'Speed Optimization', 'lines' => array( 'Faster loading websites' ) ),
	array( 'icon' => 'gauge', 'title' => 'Core Web Vitals', 'lines' => array( 'LCP, CLS & INP improvements' ) ),
	array( 'icon' => 'layers', 'title' => 'Responsive Web Design', 'lines' => array( 'Perfect on every screen' ) ),
	array( 'icon' => 'pin', 'title' => 'Google My Business (GMB)', 'lines' => array( 'Maps & local pack visibility' ) ),
	array( 'icon' => 'star', 'title' => 'Google Business Profile Optimization', 'lines' => array( 'Profiles that bring calls' ) ),
);

$awp_clients = array(
	array( 'name' => 'CoreBIM', 'place' => 'Islamabad', 'domain' => 'corebim.co', 'url' => 'https://corebim.co', 'logo' => 'https://corebim.co/wp-content/uploads/2026/08/WhatsApp_Image_2026-08-19_at_3.05.41_PM-removebg-preview.png', 'logo_text' => true ),
	array( 'name' => 'Desi Pakwaan', 'place' => 'Adelaide', 'domain' => 'desipakwaan.com.au', 'url' => 'https://desipakwaan.com.au', 'logo' => 'https://desipakwaan.com.au/wp-content/uploads/2026/09/Logo-BG.png' ),
	array( 'name' => 'Canadian Home Care Agency', 'place' => 'Canada', 'domain' => 'forevercared4services.ca', 'url' => 'https://forevercared4services.ca', 'logo' => 'local:forever-cared-logo.webp', 'logo_class' => 'logo-invert-dark logo-wide' ),
	array( 'name' => 'Royal Rest', 'place' => 'Canada', 'domain' => 'royalrest.ca', 'url' => 'https://royalrest.ca', 'logo' => 'https://royalrest.ca/wp-content/uploads/2026/02/Royalrest-logo.png.webp', 'logo_class' => 'logo-invert-dark', 'img' => 'royal-rest.webp' ),
	array( 'name' => 'QuickSumHub', 'logo' => 'https://www.google.com/s2/favicons?domain=quicksumhub.com&sz=128', 'logo_class' => 'logo-favicon' ),
	array( 'name' => 'The UK Magazine', 'logo' => 'https://www.google.com/s2/favicons?domain=theukmagazine.com&sz=128', 'logo_class' => 'logo-favicon' ),
	array( 'name' => 'Merit Chemical', 'logo' => 'https://www.google.com/s2/favicons?domain=meritchemical.com&sz=128', 'logo_class' => 'logo-favicon' ),
);

$awp_stats = array(
	array( 'icon' => 'layers', 'value' => 7, 'label' => 'Featured Projects' ),
	array( 'icon' => 'wrench', 'value' => 15, 'label' => 'Skills in My Toolkit' ),
	array( 'icon' => 'check', 'value' => 2, 'label' => 'Specialisms — WordPress & SEO' ),
);
?>

<main id="main">

	<!-- ============================== HERO ============================== -->
	<section class="hero" id="home">
		<div class="hero-glow" aria-hidden="true"></div>

		<h1 class="hero-name hero-anim" style="--d:.15s">ABDUL WASAY M.</h1>

		<?php if ( $awp_socials ) : ?>
			<div class="social-rail hero-anim" style="--d:.55s">
				<?php foreach ( $awp_socials as $awp_social ) : ?>
					<a href="<?php echo esc_url( $awp_social['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $awp_social['label'] ); ?>">
						<?php echo awp_icon( $awp_social['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="hero-left hero-anim" style="--d:.35s">
			<p class="hero-tagline">WordPress &amp;<br><span class="text-red">SEO Expert</span></p>
			<p class="availability"><span class="pulse-dot" aria-hidden="true"></span><?php echo esc_html( awp_opt( 'availability' ) ); ?></p>
			<p class="hero-para">I design, develop and optimize modern WordPress websites — then make them rank with Local SEO, technical SEO and speed optimization.</p>
			<div class="hero-buttons">
				<a class="btn btn-cream" href="#works">Explore My Work <?php echo awp_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></a>
				<a class="btn btn-cream" href="#contact">Contact Me</a>
			</div>
		</div>

		<div class="hero-portrait hero-anim" style="--d:.25s">
			<img src="<?php echo esc_url( $awp_img . 'abdul-wasay-cartoon.webp' ); ?>" alt="Cartoon portrait of Abdul Wasay M." width="920" height="939" fetchpriority="high">
		</div>

		<p class="hero-tagline hero-tagline-right hero-anim" style="--d:.45s">That Designs<br>and Ranks<br><span class="text-red">Your Business Websites</span></p>

		<div class="marquee marquee-tilt" aria-hidden="true">
			<div class="marquee-track">
				<?php for ( $awp_r = 0; $awp_r < 2; $awp_r++ ) : ?>
					<span class="marquee-group">
						<?php foreach ( $awp_marquee_items as $awp_item ) : ?>
							<span><?php echo esc_html( $awp_item ); ?></span><i>&#10022;</i>
						<?php endforeach; ?>
					</span>
				<?php endfor; ?>
			</div>
		</div>
		<div class="marquee marquee-bottom" aria-hidden="true">
			<div class="marquee-track marquee-reverse">
				<?php for ( $awp_r = 0; $awp_r < 2; $awp_r++ ) : ?>
					<span class="marquee-group">
						<?php foreach ( $awp_marquee_items as $awp_item ) : ?>
							<span><?php echo esc_html( $awp_item ); ?></span><i>&#10022;</i>
						<?php endforeach; ?>
					</span>
				<?php endfor; ?>
			</div>
		</div>

		<a class="scroll-cue" href="#about" aria-label="Scroll down to About">
			<span>Scroll</span>
			<span class="scroll-line" aria-hidden="true"></span>
		</a>
	</section>

	<!-- ============================== ABOUT ============================== -->
	<section class="section" id="about">
		<div class="wrap">
			<p class="eyebrow reveal">About Me</p>
			<h2 class="section-title reveal" style="--d:.08s">Turning Ideas Into <span class="text-red">Ranking Websites</span></h2>

			<div class="about-card reveal" style="--d:.15s">
				<div class="about-photo">
					<div class="oval-frame">
						<img src="<?php echo esc_url( $awp_img . 'abdul-wasay-chair.webp' ); ?>" alt="Abdul Wasay M. sitting on a chair, cartoon" width="625" height="1100" loading="lazy">
					</div>
					<div class="about-badge">
						<strong>Since<br>2024</strong>
						<span>WordPress &amp; SEO Expert</span>
					</div>
				</div>
				<div class="about-text">
					<h3>Hi, I&rsquo;m <span class="text-red">Abdul Wasay M.</span> — WordPress Developer &amp; Local SEO Expert</h3>
					<p>As an SEO expert in Islamabad, I provide <a href="#services">SEO services Islamabad</a> businesses can rely on to rank higher on Google. I am a WordPress Developer &amp; SEO Expert with practical experience in designing, developing, and optimizing modern websites. I specialize in creating responsive and user-friendly WordPress websites using WordPress, Elementor, HTML, CSS, WooCommerce, and Vibe Coding.</p>
					<p>As a <a href="#works">website designer in Islamabad</a>, I build fast, responsive websites, and my SEO services Islamabad clients choose cover Local SEO from keyword research to technical fixes. Alongside web development, I have hands-on experience in Local SEO, keyword research, technical SEO, on-page SEO, SEO audits, and website speed optimization. I focus on combining professional design with strong technical foundations and effective SEO strategies to improve website performance and online visibility.</p>
					<p>My mission is to build high-quality, responsive, and SEO-friendly websites that help businesses establish a stronger online presence. I studied Intermediate in Computer Science at Superior Group of Colleges, Gujrat, and completed WordPress Designing &amp; Local SEO training at iSkills, Pakistan. I follow <a href="https://developers.google.com/search/docs/fundamentals/seo-starter-guide" target="_blank" rel="noopener">Google Search Essentials</a> and <a href="https://wordpress.org/documentation/" target="_blank" rel="noopener">WordPress.org documentation</a> best practices on every project.</p>
					<ul class="about-facts">
						<li><strong>2024 – Present</strong><span>WordPress &amp; SEO Expert</span></li>
						<li><strong>2025 – Present</strong><span>SEO Expert</span></li>
						<li><strong>Working Now</strong><span>SEO Intern, <a href="https://euroshub.com" target="_blank" rel="noopener">Euroshub</a>, Rawalpindi</span></li>
					</ul>
				</div>
			</div>

			<h3 class="tools-title reveal">Tools I Work With</h3>
			<div class="tools-carousel reveal" aria-label="Tools I work with">
				<div class="marquee-track tools-track">
					<?php for ( $awp_r = 0; $awp_r < 2; $awp_r++ ) : ?>
						<span class="marquee-group tools-group">
							<?php foreach ( $awp_tools as $awp_tool ) : ?>
								<span class="tool-card">
									<img class="tool-logo <?php echo esc_attr( $awp_tool['class'] ?? '' ); ?>" src="<?php echo esc_url( $awp_tool['logo'] ); ?>" alt="<?php echo esc_attr( $awp_tool['label'] ); ?> logo" loading="lazy">
								</span>
							<?php endforeach; ?>
						</span>
					<?php endfor; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- ============================== WHY ME ============================== -->
	<section class="section" id="why">
		<div class="wrap">
			<p class="eyebrow reveal">Why Choose Me</p>
			<h2 class="section-title reveal" style="--d:.08s">Why Work <span class="text-red">With Me?</span></h2>
			<p class="section-intro reveal" style="--d:.15s">One person for your website and your rankings — SEO services Islamabad companies and small businesses trust, with no hand-offs and no gaps between design and SEO, from a website designer in Islamabad who also ranks what he builds.</p>

			<div class="why-list" id="why-list">
				<?php foreach ( $awp_why as $awp_i => $awp_row ) : ?>
					<div class="why-row reveal" style="--d:<?php echo esc_attr( $awp_i * 0.08 ); ?>s">
						<span class="why-number"><?php echo esc_html( sprintf( '%02d', $awp_i + 1 ) ); ?></span>
						<span class="why-dot" aria-hidden="true"></span>
						<div class="why-copy">
							<h3><?php echo esc_html( $awp_row['title'] ); ?></h3>
							<p><?php echo esc_html( $awp_row['text'] ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

		</div>
	</section>

	<!-- ============================== SERVICES ============================== -->
	<section class="section" id="services">
		<div class="wrap">
			<p class="eyebrow reveal">My Services</p>
			<h2 class="section-title reveal" style="--d:.08s">SEO Services Islamabad <span class="text-red">That Grow Your Business</span></h2>
			<p class="section-intro reveal" style="--d:.15s">From website development Islamabad projects to complete <a href="#contact">SEO services in Islamabad</a>, I help local businesses get found, get calls, and grow — as your SEO expert in Islamabad and <a href="#about">WordPress developer in Islamabad</a>.</p>

			<div class="skills-carousels reveal">
				<?php foreach ( array( array_slice( $awp_services, 0, 8 ), array_slice( $awp_services, 8 ) ) as $awp_row => $awp_row_skills ) : ?>
					<div class="skills-carousel<?php echo $awp_row ? ' skills-reverse' : ''; ?>">
						<div class="marquee-track skills-track">
							<?php for ( $awp_r = 0; $awp_r < 2; $awp_r++ ) : ?>
								<span class="marquee-group skills-group">
									<?php foreach ( $awp_row_skills as $awp_service ) : ?>
										<span class="skill-text"><?php echo esc_html( $awp_service['title'] ); ?></span>
									<?php endforeach; ?>
								</span>
							<?php endfor; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- ============================== CLIENTS ============================== -->
	<section class="section" id="clients">
		<div class="wrap">
			<p class="eyebrow reveal">Clients &amp; Projects</p>
			<h2 class="section-title reveal" style="--d:.08s">Brands I&rsquo;ve <span class="text-red">Worked With</span></h2>
		</div>

		<div class="clients-marquee reveal" aria-label="Featured project names">
			<?php for ( $awp_row = 0; $awp_row < 2; $awp_row++ ) : ?>
				<div class="clients-row">
					<div class="marquee-track<?php echo 1 === $awp_row ? ' marquee-reverse' : ''; ?>">
						<?php for ( $awp_r = 0; $awp_r < 2; $awp_r++ ) : ?>
							<span class="marquee-group clients-group">
								<?php for ( $awp_repeat = 0; $awp_repeat < 3; $awp_repeat++ ) : ?>
									<?php foreach ( $awp_clients as $awp_project ) : ?>
										<span class="client-logo"><img class="<?php echo esc_attr( $awp_project['logo_class'] ?? '' ); ?>" src="<?php echo esc_url( 0 === strpos( $awp_project['logo'], 'local:' ) ? $awp_img . substr( $awp_project['logo'], 6 ) : $awp_project['logo'] ); ?>" alt="<?php echo esc_attr( $awp_project['name'] ); ?> logo" loading="lazy"><?php if ( ! empty( $awp_project['logo_text'] ) ) : ?><span class="client-logo-text">CORE<span>BIM</span></span><?php elseif ( ! empty( $awp_project['logo_label'] ) ) : ?><span class="client-logo-text client-logo-label"><?php echo esc_html( $awp_project['logo_label'] ); ?></span><?php endif; ?></span><i>&#10022;</i>
									<?php endforeach; ?>
								<?php endfor; ?>
							</span>
						<?php endfor; ?>
					</div>
				</div>
			<?php endfor; ?>
		</div>

		<div class="wrap">
			<div class="stats-grid">
				<?php foreach ( $awp_stats as $awp_i => $awp_stat ) : ?>
					<div class="stat-card reveal" style="--d:<?php echo esc_attr( $awp_i * 0.1 ); ?>s">
						<span class="stat-ring"><?php echo awp_icon( $awp_stat['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
						<span class="stat-number" data-count="<?php echo esc_attr( $awp_stat['value'] ); ?>">0</span>
						<span class="stat-label"><?php echo esc_html( $awp_stat['label'] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- ============================== WORKS ============================== -->
	<section class="section" id="works">
		<div class="wrap">
			<p class="eyebrow reveal">My Works</p>
			<h2 class="section-title reveal" style="--d:.08s">Featured <span class="text-red">Projects</span></h2>

			<div class="works-grid" id="works-grid">
				<?php foreach ( array_slice( awp_projects_list(), 0, 3 ) as $awp_i => $awp_project ) : ?>
					<?php
					$awp_work_img = trim( (string) awp_opt( 'work_img_' . ( $awp_i + 1 ) ) );
					if ( ! $awp_work_img && ! empty( $awp_project['img'] ) ) {
						$awp_work_img = ( 0 === strpos( $awp_project['img'], 'http' ) ) ? $awp_project['img'] : $awp_img . $awp_project['img'];
					}
					if ( ! $awp_work_img ) {
						$awp_work_img = 'https://s0.wp.com/mshots/v1/' . rawurlencode( $awp_project['url'] ) . '?w=1200';
					}
					?>
					<a class="work-card reveal<?php echo $awp_i >= 3 ? ' work-extra' : ''; ?>" style="--d:<?php echo esc_attr( ( $awp_i % 3 ) * 0.1 ); ?>s" href="<?php echo esc_url( $awp_project['url'] ); ?>" target="_blank" rel="noopener">
						<?php if ( $awp_work_img ) : ?>
							<img src="<?php echo esc_url( $awp_work_img ); ?>" alt="<?php echo esc_attr( $awp_project['name'] ); ?> website" loading="lazy">
						<?php else : ?>
							<span class="work-tile"><span class="work-initial"><?php echo esc_html( mb_substr( $awp_project['name'], 0, 1 ) ); ?></span></span>
						<?php endif; ?>
						<span class="work-shade" aria-hidden="true"></span>
						<span class="work-meta">
							<span class="work-place"><?php echo esc_html( $awp_project['place'] ); ?> &middot; <?php echo esc_html( $awp_project['domain'] ); ?></span>
							<span class="work-name"><?php echo esc_html( $awp_project['name'] ); ?></span>
						</span>
					</a>
				<?php endforeach; ?>
			</div>

			<div class="works-more reveal">
				<a class="btn btn-cream" href="<?php echo esc_url( home_url( '/all-works/' ) ); ?>">More Projects</a>
			</div>
		</div>
	</section>

	<?php if ( $awp_reviews ) : ?>
	<!-- ============================== REVIEWS ============================== -->
	<section class="section" id="reviews">
		<div class="wrap">
			<p class="eyebrow reveal">Client Reviews</p>
			<h2 class="section-title reveal" style="--d:.08s">What Clients <span class="text-red">Say</span></h2>

			<div class="reviews reveal" id="reviews-carousel">
				<div class="review-brand">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/logo/logo-icon.svg' ); ?>" alt="" width="120" height="120" loading="lazy">
					<span>Abdul Wasay M.</span>
				</div>
				<div class="review-slides">
					<?php foreach ( $awp_reviews as $awp_i => $awp_review ) : ?>
						<figure class="review-slide<?php echo 0 === $awp_i ? ' is-active' : ''; ?>">
							<figcaption>
								<span class="review-name"><?php echo esc_html( $awp_review['name'] ); ?></span>
								<span class="review-role"><?php echo esc_html( $awp_review['role'] ? $awp_review['role'] : 'Client' ); ?></span>
							</figcaption>
							<span class="review-stars" aria-label="5 out of 5 stars">
								<?php for ( $awp_s = 0; $awp_s < 5; $awp_s++ ) : ?>
									<?php echo awp_icon( 'star' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
								<?php endfor; ?>
							</span>
							<blockquote><?php echo esc_html( $awp_review['text'] ); ?></blockquote>
						</figure>
					<?php endforeach; ?>
					<?php if ( count( $awp_reviews ) > 1 ) : ?>
						<div class="review-controls">
							<button class="review-btn" id="review-prev" type="button" aria-label="Previous review"><?php echo awp_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></button>
							<button class="review-btn" id="review-next" type="button" aria-label="Next review"><?php echo awp_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></button>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- ============================== CONTACT ============================== -->
	<section class="section" id="contact">
		<div class="wrap">
			<p class="eyebrow eyebrow-left reveal">Contact Me</p>
			<h2 class="section-title title-left reveal" style="--d:.08s">Let&rsquo;s Build Something <span class="text-red">That Ranks</span></h2>

			<?php if ( 'sent' === $awp_enquiry ) : ?>
				<p class="form-notice form-notice-ok" role="status">Thank you — your enquiry has been received. I will reply soon.</p>
			<?php elseif ( 'error' === $awp_enquiry ) : ?>
				<p class="form-notice form-notice-error" role="alert">Something went wrong. Please check your name, email and message, then try again — or message me on WhatsApp.</p>
			<?php endif; ?>

			<div class="contact-grid">
				<form class="contact-form reveal" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="awp_contact">
					<?php wp_nonce_field( 'awp_contact', 'awp_contact_nonce' ); ?>
					<p class="hp-field" aria-hidden="true">
						<label>Leave this field empty <input type="text" name="awp_website" tabindex="-1" autocomplete="off"></label>
					</p>
					<div class="form-row">
						<label>Your name *
							<input type="text" name="awp_name" required autocomplete="name" placeholder="Your full name">
						</label>
						<label>Your email *
							<input type="email" name="awp_email" required autocomplete="email" placeholder="you@example.com">
						</label>
					</div>
					<div class="form-row">
						<label>WhatsApp number
							<input type="tel" name="awp_whatsapp" autocomplete="tel" placeholder="+92 ...">
						</label>
						<label>Service you need
							<select name="awp_service">
								<option>WordPress Development</option>
								<option>Local SEO</option>
								<option>Technical &amp; On-Page SEO</option>
								<option>Speed &amp; Core Web Vitals</option>
								<option>WooCommerce Store</option>
								<option>Something else</option>
							</select>
						</label>
					</div>
					<label>Timeline
						<select name="awp_timeline">
							<option>As soon as possible</option>
							<option>Within 2–4 weeks</option>
							<option>Within 1–3 months</option>
							<option>Just exploring</option>
						</select>
					</label>
					<label>Your message *
						<textarea name="awp_message" rows="5" required placeholder="Tell me about your project, website or goals..."></textarea>
					</label>
					<button class="btn btn-cream btn-submit" type="submit">Send Enquiry <?php echo awp_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></button>
				</form>

				<div class="contact-info">
					<a class="info-card info-highlight reveal" href="mailto:<?php echo esc_attr( awp_opt( 'email' ) ); ?>">
						<span class="info-icon"><?php echo awp_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
						<span><strong>Email me</strong><small><?php echo esc_html( awp_opt( 'email' ) ); ?></small></span>
					</a>
					<?php if ( $awp_wa_url ) : ?>
						<a class="info-card reveal" style="--d:.08s" href="<?php echo esc_url( $awp_wa_url ); ?>" target="_blank" rel="noopener">
							<span class="info-icon"><?php echo awp_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
							<span><strong>WhatsApp / Phone</strong><small><?php echo esc_html( awp_opt( 'whatsapp' ) ); ?></small></span>
						</a>
					<?php endif; ?>
					<div class="info-card reveal" style="--d:.16s">
						<span class="info-icon"><?php echo awp_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
						<span><strong>Location</strong><small><?php echo esc_html( awp_opt( 'location' ) ); ?></small></span>
					</div>
					<div class="info-card reveal" style="--d:.24s">
						<span class="info-icon"><?php echo awp_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
						<span><strong>Availability</strong><small><?php echo esc_html( awp_opt( 'availability' ) ); ?></small></span>
					</div>

					<?php if ( $awp_socials ) : ?>
						<div class="follow-me reveal" style="--d:.3s">
							<span>Follow me</span>
							<div class="social-row">
								<?php foreach ( $awp_socials as $awp_social ) : ?>
									<a class="social-circle" href="<?php echo esc_url( $awp_social['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $awp_social['label'] ); ?>">
										<?php echo awp_icon( $awp_social['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
									</a>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- ============================== CTA ============================== -->
	<section class="section cta-section">
		<div class="wrap">
			<div class="cta-panel reveal">
				<p class="eyebrow">Ready When You Are</p>
				<h2 class="cta-title">Let&rsquo;s Make Your Website <span class="text-red">Rank &amp; Convert</span></h2>
				<p class="cta-text">A fast, responsive WordPress website with Local SEO built in from day one — that is what I do.</p>
				<div class="cta-buttons">
					<a class="btn btn-cream" href="#contact">Start a Project <?php echo awp_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></a>
					<?php if ( $awp_wa_url ) : ?>
						<a class="btn btn-outline" href="<?php echo esc_url( $awp_wa_url ); ?>" target="_blank" rel="noopener">WhatsApp Me</a>
					<?php endif; ?>
				</div>
				<span class="cta-dashes" aria-hidden="true"></span>
				<p class="cta-foot">WordPress Developer since 2024 &middot; SEO Expert since 2025 &middot; <?php echo esc_html( awp_opt( 'location' ) ); ?></p>
			</div>
		</div>
	</section>

</main>

<?php
get_footer();
