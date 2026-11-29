<?php

/**
 * News cards listing: static grid for up to four cards, otherwise Swiper.
 *
 * @package ntronica
 *
 * @var array $args {
 *     @type string $id         Section id.
 *     @type string $title      Heading.
 *     @type string $lead       Intro text.
 *     @type string $modifier   Optional BEM modifier (e.g. press).
 *     @type array  $items      Cards: array{ date: string, title: string, url?: string }.
 *     @type string $nav_prefix Aria-label prefix for slider buttons.
 * }
 */

if (! isset($args) || ! is_array($args)) {
	$args = array();
}

$ntronica_feed = wp_parse_args(
	$args,
	array(
		'id'         => '',
		'title'      => '',
		'lead'       => '',
		'modifier'   => '',
		'items'      => array(),
		'nav_prefix' => '',
	)
);

$ntronica_class = 'news-feed';
if ('' !== $ntronica_feed['modifier']) {
	$ntronica_class .= ' news-feed--' . sanitize_html_class($ntronica_feed['modifier']);
}

$ntronica_nav_prefix = $ntronica_feed['nav_prefix'];
if ('' === $ntronica_nav_prefix) {
	$ntronica_nav_prefix = $ntronica_feed['title'];
}

$ntronica_items = is_array($ntronica_feed['items']) ? $ntronica_feed['items'] : array();
$ntronica_use_slider = count($ntronica_items) > 4;
?>
<section class="<?php echo esc_attr($ntronica_class); ?>" id="<?php echo esc_attr($ntronica_feed['id']); ?>">
	<div class="container">
		<h2 class="title news-feed__title"><?php echo esc_html($ntronica_feed['title']); ?></h2>
		<?php if ('' !== $ntronica_feed['lead']) : ?>
			<div class="row">
				<div class="col-12 col-md-6">
					<p class="text-block news-feed__lead"><?php echo esc_html($ntronica_feed['lead']); ?></p>
				</div>
			</div>
		<?php endif; ?>

		<?php if ($ntronica_items) : ?>
			<?php if ($ntronica_use_slider) : ?>
			<div class="swiper news-feed-slider">
			<?php endif; ?>
				<div class="<?php echo $ntronica_use_slider ? 'swiper-wrapper' : 'row news-feed__grid'; ?>">
					<?php foreach ($ntronica_items as $ntronica_item) : ?>
						<?php if (! $ntronica_use_slider) : ?>
						<div class="col-6 col-md-3">
						<?php endif; ?>
						<?php
						get_template_part(
							'components/templates-parts/card',
							'news',
							array(
								'date'  => isset($ntronica_item['date']) ? $ntronica_item['date'] : '',
								'title' => isset($ntronica_item['title']) ? $ntronica_item['title'] : '',
								'url'   => isset($ntronica_item['url']) ? $ntronica_item['url'] : '#',
								'image' => isset($ntronica_item['image']) ? $ntronica_item['image'] : '',
								'class' => $ntronica_use_slider ? 'news-card--feed swiper-slide' : 'news-card--feed',
							)
						);
						?>
						<?php if (! $ntronica_use_slider) : ?>
						</div>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>

			<?php if ($ntronica_use_slider) : ?>
				<div class="slider-nav news-feed__nav">
					<?php ntronica_slider_nav_button('prev', sprintf(ntronica_ui_text('Previous: %s'), $ntronica_nav_prefix)); ?>
					<p class="text-block slider-nav__fraction" aria-live="polite"></p>
					<?php ntronica_slider_nav_button('next', sprintf(ntronica_ui_text('Next: %s'), $ntronica_nav_prefix)); ?>
				</div>
			</div>
			<?php endif; ?>
		<?php endif; ?>
	</div>
</section>
