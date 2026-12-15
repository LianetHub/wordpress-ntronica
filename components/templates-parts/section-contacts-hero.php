<?php

/**
 * Contacts: Hero
 *
 * @package ntronica
 */

$ntronica_contacts_img = IMG_PATH . '/contacts/';
?>
<section class="section-contacts-hero band-full" aria-label="<?php echo esc_attr__('Contacts', 'ntronica'); ?>">
	<div class="section-contacts-hero__media" aria-hidden="true">
		<img
			class="section-contacts-hero__img"
			src="<?php echo esc_url($ntronica_contacts_img . 'hero.png'); ?>"
			alt="<?php echo esc_attr__('Laboratory technicians working at microscopes in a sterile facility', 'ntronica'); ?>"
			width="2560"
			height="1100">
	</div>

	<div class="container section-contacts-hero__inner">
		<div class="section-contacts-hero__top">
			<nav class="section-contacts-hero__nav" aria-label="<?php echo esc_attr__('Contacts sections', 'ntronica'); ?>">
				<a class="section-contacts-hero__nav-link" href="#about"><?php echo esc_html__('Company information', 'ntronica'); ?></a>
				<a class="section-contacts-hero__nav-link" href="#our-representative"><?php echo esc_html__('Our representative', 'ntronica'); ?></a>
				<a class="section-contacts-hero__nav-link" href="#contacts"><?php echo esc_html__('Contact us', 'ntronica'); ?></a>
			</nav>
			<?php get_template_part('components/templates-parts/lang-switcher'); ?>
		</div>

		<p class="section-contacts-hero__tagline"><?php echo esc_html__('We develop innovative equipment to enable the full cycle of microelectronics production and complex r&d activities', 'ntronica'); ?></p>

		<h1 class="section-contacts-hero__title"><?php echo esc_html__('Contacts', 'ntronica'); ?></h1>
	</div>
</section>
