<?php

/**
 * About: Hero
 *
 * @package ntronica
 */

$ntronica_about_img = IMG_PATH . '/about/';
?>
<section
	class="page-hero band-full"
	style="background-image: url('<?php echo esc_url($ntronica_about_img . 'hero.webp'); ?>');">
	<div class="container page-hero__inner">
		<div class="page-hero__top">
			<nav class="page-hero__nav" aria-label="<?php echo esc_attr__('About sections', 'ntronica'); ?>">
				<a class="page-hero__nav-link" href="#overview"><?php echo esc_html__('Company overview', 'ntronica'); ?></a>
				<a class="page-hero__nav-link" href="#goal"><?php echo esc_html__('Our goal', 'ntronica'); ?></a>
				<a class="page-hero__nav-link" href="#about-us"><?php echo esc_html__('About us', 'ntronica'); ?></a>
			</nav>
			<?php get_template_part('components/templates-parts/lang-switcher'); ?>
		</div>

		<p class="page-hero__tagline"><?php echo esc_html__('We develop innovative equipment to enable the full cycle of microelectronics production and complex r&d activities', 'ntronica'); ?></p>

		<h1 class="page-hero__title"><?php echo esc_html__('About', 'ntronica'); ?></h1>
	</div>
</section>
