<?php

/**
 * Section: Media publications
 *
 * @package ntronica
 *
 * @var array $args {
 *     @type array $items Cards: array{ date: string, title: string, excerpt: string, url?: string }.
 * }
 */

if (! isset($args) || ! is_array($args)) {
	$args = array();
}

$ntronica_media = wp_parse_args(
	$args,
	array(
		'items' => array(),
	)
);

$ntronica_items = is_array($ntronica_media['items']) ? $ntronica_media['items'] : array();
?>
<section class="media-publications" id="media">
	<div class="container">
		<h2 class="title media-publications__title"><?php echo esc_html__('Media publications', 'ntronica'); ?></h2>

		<?php if ($ntronica_items) : ?>
			<div class="swiper media-publications-slider">
				<div class="swiper-wrapper">
					<?php foreach ($ntronica_items as $ntronica_item) : ?>
						<?php
						$ntronica_url = isset($ntronica_item['url']) ? $ntronica_item['url'] : '#';
						?>
						<article class="media-card swiper-slide">
							<a class="media-card__link" href="<?php echo esc_url($ntronica_url); ?>">
								<p class="media-card__date"><?php echo esc_html($ntronica_item['date']); ?></p>
								<h3 class="media-card__title"><?php echo esc_html($ntronica_item['title']); ?></h3>
								<p class="media-card__excerpt text-lead"><?php echo esc_html($ntronica_item['excerpt']); ?></p>
							</a>
						</article>
					<?php endforeach; ?>
				</div>

				<div class="slider-nav media-publications__nav">
					<?php ntronica_slider_nav_button('prev', __('Previous media publications', 'ntronica')); ?>
					<p class="text-block slider-nav__fraction" aria-live="polite"></p>
					<?php ntronica_slider_nav_button('next', __('Next media publications', 'ntronica')); ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>