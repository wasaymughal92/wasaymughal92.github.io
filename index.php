<?php
/**
 * Fallback template — the portfolio itself lives in front-page.php.
 *
 * @package Abdul_Wasay_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main class="wrap fallback-main">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<article class="fallback-post">
				<h1><?php the_title(); ?></h1>
				<div><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	<?php else : ?>
		<article class="fallback-post">
			<h1>Abdul Wasay M.</h1>
			<p>WordPress Developer &amp; Local SEO Expert. <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Go to the homepage</a>.</p>
		</article>
	<?php endif; ?>
</main>
<?php
get_footer();
