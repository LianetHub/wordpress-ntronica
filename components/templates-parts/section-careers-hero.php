<?php

/**
 * Careers: Hero
 *
 * @package ntronica
 */

$ntronica_careers_img = IMG_PATH . '/careers/';
?>
<section class="page-hero band-full" aria-label="<?php echo esc_attr__('Careers', 'ntronica'); ?>">
	<div class="page-hero__media" aria-hidden="true">
		<img
			class="page-hero__img"
			src="<?php echo esc_url($ntronica_careers_img . 'hero.png'); ?>"
			alt="<?php echo esc_attr__('Engineer in a cleanroom suit operating laboratory equipment', 'ntronica'); ?>"
			width="2560"
			height="1100">
	</div>

	<div class="container page-hero__inner">
		<div class="page-hero__top">
			<nav class="page-hero__nav" aria-label="<?php echo esc_attr__('Careers sections', 'ntronica'); ?>">
				<a class="page-hero__nav-link" href="#team"><?php echo esc_html__('Our team', 'ntronica'); ?></a>
				<a class="page-hero__nav-link" href="#careers"><?php echo esc_html__('Immediate vacancies', 'ntronica'); ?></a>
				<a class="page-hero__nav-link" href="#contacts"><?php echo esc_html__('Contact us', 'ntronica'); ?></a>
			</nav>
			<?php get_template_part('components/templates-parts/lang-switcher'); ?>
		</div>

		<p class="page-hero__tagline page-hero__tagline--dark"><?php echo esc_html__('We develop innovative equipment to enable the full cycle of microelectronics production and complex r&d activities', 'ntronica'); ?></p>

		<h1 class="page-hero__title"><?php echo esc_html__('Careers', 'ntronica'); ?></h1>
	</div>
</section>
