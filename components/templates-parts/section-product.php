<?php

/**
 * Single product: hero, quick specs, gallery, key features, process description.
 *
 * Data is loaded from ACF fields.
 *
 * @package ntronica
 */

$ntronica_product_id = get_the_ID();

$ntronica_tagline        = get_field('product_tagline');
$ntronica_intro          = get_field('product_intro');
$ntronica_quick_specs    = get_field('product_quick_specs');
$ntronica_gallery        = get_field('product_gallery');
$ntronica_key_features   = get_field('product_key_features');
$ntronica_process_text   = get_field('product_process_text');
$ntronica_process_stages = get_field('product_process_stages');
$ntronica_micrographs    = get_field('product_micrographs');
$ntronica_sections      = get_field('product_sections');
$ntronica_sections      = is_array($ntronica_sections) ? $ntronica_sections : array();

if (! is_array($ntronica_quick_specs)) {
	$ntronica_quick_specs = array();
}
if (! is_array($ntronica_gallery)) {
	$ntronica_gallery = array();
}
$ntronica_gallery = array_values(array_filter(array_map(static function ($slide) {
	if (! is_array($slide)) {
		return null;
	}
	$url = wp_get_attachment_image_url((int) ($slide['image'] ?? 0), 'large');
	if (! $url) {
		return null;
	}
	return array(
		'url'     => $url,
		'caption' => (string) ($slide['caption'] ?? ''),
	);
}, $ntronica_gallery)));
$ntronica_gallery_count = count($ntronica_gallery);
if (! is_array($ntronica_key_features)) {
	$ntronica_key_features = array();
}
$ntronica_key_features_chunks = array_chunk($ntronica_key_features, max(1, (int) ceil(count($ntronica_key_features) / 2)));

if (! is_string($ntronica_process_text) || '' === $ntronica_process_text) {
	$ntronica_process_text = false;
}
if (! is_array($ntronica_process_stages)) {
	$ntronica_process_stages = array();
}
if (! is_array($ntronica_micrographs)) {
	$ntronica_micrographs = array();
}

$ntronica_has_process     = $ntronica_process_text || ! empty($ntronica_process_stages);
$ntronica_has_micrographs = ! empty($ntronica_micrographs);
?>
<article class="product">
	<div class="container">
		<div class="row product__hero">
			<div class="col-12 col-md-6">
				<h1 class="product__title"><?php the_title(); ?></h1>
			</div>

			<?php if ($ntronica_tagline) : ?>
				<div class="col-12 col-md-6">
					<p class="subtitle fs-italic product__tagline"><?php echo esc_html($ntronica_tagline); ?></p>
				</div>
			<?php endif; ?>
		</div>

		<div class="row product__overview">
			<div class="col-12 col-md-6 product__summary">
				<?php if ($ntronica_intro) : ?>
					<p class="text-block product__intro"><?php echo esc_html($ntronica_intro); ?></p>
				<?php endif; ?>

				<div class="row product__summary-footer">
					<div class="col-12 col-md-8">
						<?php if (! empty($ntronica_quick_specs)) : ?>
							<dl class="product__specs">
								<?php foreach ($ntronica_quick_specs as $ntronica_spec) : ?>
									<div class="product__spec">
										<dt class="text-block product__spec-label"><?php echo esc_html($ntronica_spec['label']); ?></dt>
										<dd class="text-block product__spec-value"><?php echo esc_html($ntronica_spec['value']); ?></dd>
									</div>
								<?php endforeach; ?>
							</dl>
						<?php endif; ?>

						<a class="btn-box product__contact" href="<?php echo esc_url(ntronica_page_url('contacts')); ?>"><?php echo esc_html(ntronica_ui_text('CONTACT US')); ?></a>
					</div>
				</div>
			</div>

			<?php if (! empty($ntronica_gallery)) : ?>
				<div class="col-12 col-md-6 product__media">
					<div class="swiper product-gallery">
						<div class="swiper-wrapper">
							<?php foreach ($ntronica_gallery as $ntronica_slide) : ?>
								<?php
								$ntronica_slide_url  = $ntronica_slide['url'];
								$ntronica_slide_alt  = $ntronica_slide['caption'];
								?>
								<?php if ($ntronica_slide_url) : ?>
									<div class="swiper-slide" data-caption="<?php echo esc_attr($ntronica_slide_alt); ?>">
										<a class="product__image-link" href="<?php echo esc_url($ntronica_slide_url); ?>" data-fancybox="product-images" data-caption="<?php echo esc_attr($ntronica_slide_alt); ?>">
											<img
												class="product-gallery__img"
												src="<?php echo esc_url($ntronica_slide_url); ?>"
												alt="<?php echo esc_attr($ntronica_slide_alt); ?>"
												width="945"
												height="945">
										</a>
									</div>
								<?php endif; ?>
							<?php endforeach; ?>
						</div>

							<div class="product-gallery__footer">
								<p class="text-block product-gallery__caption" aria-live="polite">
									<?php echo esc_html($ntronica_gallery[0]['caption']); ?>
								</p>
								<div class="slider-nav product-gallery__nav">
									<?php if ($ntronica_gallery_count > 1) { ntronica_slider_nav_button('prev', 'Previous view'); } ?>
									<p class="text-block slider-nav__fraction" aria-live="polite">01/<?php echo esc_html(sprintf('%02d', $ntronica_gallery_count)); ?></p>
									<?php if ($ntronica_gallery_count > 1) { ntronica_slider_nav_button('next', 'Next view'); } ?>
								</div>
							</div>
					</div>
				</div>
			<?php endif; ?>
		</div>

		<?php if (! empty($ntronica_key_features_chunks)) : ?>
			<div class="product__features">
				<p class="subtitle fs-italic product__subtitle"><?php echo esc_html(ntronica_ui_text('Key features:')); ?></p>

				<div class="row product__features-grid">
					<?php foreach ($ntronica_key_features_chunks as $ntronica_list) : ?>
						<div class="col-12 col-md-6">
							<ul class="feature-list">
								<?php foreach ($ntronica_list as $ntronica_item) : ?>
									<li><?php echo esc_html(is_array($ntronica_item) ? ($ntronica_item['text'] ?? '') : $ntronica_item); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

		<?php foreach ($ntronica_sections as $ntronica_section) : ?>
			<?php if (! empty($ntronica_section['modules'])) { continue; } ?>
			<section class="product__features">
				<?php if (! empty($ntronica_section['title'])) : ?><h2 class="subtitle fs-italic product__subtitle"><?php echo esc_html($ntronica_section['title']); ?></h2><?php endif; ?>
				<?php if (! empty($ntronica_section['text'])) : ?><p class="text-block product__section-text"><?php echo esc_html($ntronica_section['text']); ?></p><?php endif; ?>
				<?php if (! empty($ntronica_section['items'])) : ?>
					<div class="row product__features-grid">
						<?php foreach (array_chunk($ntronica_section['items'], max(1, (int) ceil(count($ntronica_section['items']) / 2))) as $ntronica_items) : ?>
							<div class="col-12 col-md-6">
								<ul class="feature-list">
									<?php foreach ($ntronica_items as $ntronica_item) : ?><li><?php echo esc_html($ntronica_item['text'] ?? ''); ?></li><?php endforeach; ?>
								</ul>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</section>
		<?php endforeach; ?>
		<?php if ($ntronica_has_process) : ?>
			<div class="row product__process">
				<div class="col-12 col-md-6">
					<h2 class="title product__process-title"><?php echo esc_html(ntronica_ui_text('Process description')); ?></h2>
					<?php if ($ntronica_process_text) : ?>
						<p class="text-block product__process-text"><?php echo esc_html($ntronica_process_text); ?></p>
					<?php endif; ?>
				</div>

				<?php if (! empty($ntronica_process_stages)) : ?>
					<div class="col-12 col-md-6">
						<p class="subtitle fs-italic product__subtitle">Results after 3 etching stages:</p>
						<ul class="feature-list">
							<?php foreach ($ntronica_process_stages as $ntronica_stage) : ?>
								<li><?php echo esc_html(is_array($ntronica_stage) ? ($ntronica_stage['text'] ?? '') : $ntronica_stage); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ($ntronica_has_micrographs) : ?>
			<div class="row product__micrographs">
				<?php foreach ($ntronica_micrographs as $ntronica_shot) : ?>
					<?php
					$ntronica_shot_id  = is_array($ntronica_shot) ? $ntronica_shot['image'] : 0;
					$ntronica_shot_url = $ntronica_shot_id ? wp_get_attachment_image_url($ntronica_shot_id, 'large') : '';
					$ntronica_shot_alt = is_array($ntronica_shot) ? ($ntronica_shot['alt'] ?: '') : '';
					?>
					<?php if ($ntronica_shot_url) : ?>
						<div class="<?php echo count($ntronica_micrographs) >= 4 ? 'col-6 col-md-3' : 'col-12 col-md-' . (int) (12 / count($ntronica_micrographs)); ?>">
							<a class="product__image-link" href="<?php echo esc_url($ntronica_shot_url); ?>" data-fancybox="product-images">
								<img
									class="product__micrograph"
									src="<?php echo esc_url($ntronica_shot_url); ?>"
									alt="<?php echo esc_attr($ntronica_shot_alt); ?>"
									width="461"
									height="306"
									loading="lazy">
							</a>
						</div>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</article>
