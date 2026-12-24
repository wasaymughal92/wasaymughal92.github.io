<?php
/**
 * Template Name: All Works
 */
get_header();
$awp_img = get_template_directory_uri() . '/assets/images/';
$awp_projects = awp_projects_list();
?>
<main id="main">
	<section class="section all-works">
		<div class="wrap">
			<p class="eyebrow reveal">My Works</p>
			<h1 class="section-title reveal" style="--d:.08s">All <span class="text-red">Projects</span></h1>
			<p class="all-works-intro reveal">Every website I have designed, developed and optimized — WordPress builds with Local SEO, technical SEO and speed work behind them.</p>
			<div class="works-grid all-works-grid">
				<?php foreach ( $awp_projects as $awp_i => $awp_project ) : ?>
					<?php
					$awp_work_img = trim( (string) awp_opt( 'work_img_' . ( $awp_i + 1 ) ) );
					if ( ! $awp_work_img && ! empty( $awp_project['img'] ) ) {
						$awp_work_img = ( 0 === strpos( $awp_project['img'], 'http' ) ) ? $awp_project['img'] : $awp_img . $awp_project['img'];
					}
					if ( ! $awp_work_img ) {
						$awp_work_img = 'https://s0.wp.com/mshots/v1/' . rawurlencode( $awp_project['url'] ) . '?w=1200';
					}
					?>
					<a class="work-card reveal" style="--d:<?php echo esc_attr( ( $awp_i % 3 ) * 0.1 ); ?>s" href="<?php echo esc_url( $awp_project['url'] ); ?>" target="_blank" rel="noopener">
						<img src="<?php echo esc_url( $awp_work_img ); ?>" alt="<?php echo esc_attr( $awp_project['name'] ); ?> website" loading="lazy">
						<span class="work-shade" aria-hidden="true"></span>
						<span class="work-meta">
							<span class="work-place"><?php echo esc_html( $awp_project['place'] ); ?> &middot; <?php echo esc_html( $awp_project['domain'] ); ?></span>
							<span class="work-name"><?php echo esc_html( $awp_project['name'] ); ?></span>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
			<div class="works-more reveal">
				<a class="btn btn-cream" href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to Home</a>
				<a class="btn btn-cream" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Start Your Project</a>
			</div>
		</div>
	</section>
</main>
<?php get_footer(); ?>
