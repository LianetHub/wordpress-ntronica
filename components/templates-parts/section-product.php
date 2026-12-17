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
	$image_id = (int) ($slide['image'] ?? 0);
	$url = wp_get_attachment_image_url($image_id, 'full');
	if (! $url) {
		return null;
	}
	return array(
		'image_id' => $image_id,
		'url'     => $url,
		'caption' => (string) ($slide['caption'] ?? ''),
	);
}, $ntronica_gallery)));
$ntronica_gallery_count = count($ntronica_gallery);
?>
<article class="product">
	<div class="container">
		<div class="row product__hero">
			<div class="col-12 col-md-6">
				<h1 class="product__title"><?php the_title(); ?></h1>
			</div>

			<?php if ($ntronica_tagline) : ?>
				<div class="col-12 col-md-6">
					<p class="subtitle fs-italic product__tagline"><span><?php echo esc_html($ntronica_tagline); ?></span></p>
				</div>
			<?php endif; ?>
		</div>

		<div class="row product__overview">
			<?php if (! empty($ntronica_gallery)) : ?>
				<div class="col-12 col-md-6 product__media">
					<div class="swiper product-gallery">
						<div class="swiper-wrapper">
							<?php foreach ($ntronica_gallery as $ntronica_slide_index => $ntronica_slide) : ?>
								<?php
								$ntronica_slide_url  = $ntronica_slide['url'];
								$ntronica_slide_alt  = $ntronica_slide['caption'];
								?>
								<?php if ($ntronica_slide_url) : ?>
									<div class="swiper-slide" data-caption="<?php echo esc_attr($ntronica_slide_alt); ?>">
										<a class="product__image-link" href="<?php echo esc_url($ntronica_slide_url); ?>" data-fancybox="product-images" data-caption="<?php echo esc_attr($ntronica_slide_alt); ?>">
											<?php echo ntronica_product_image($ntronica_slide['image_id'], array(
												'class' => 'product-gallery__img',
												'alt' => $ntronica_slide_alt,
												'loading' => 0 === $ntronica_slide_index ? 'eager' : 'lazy',
											)); ?>
										</a>
									</div>
								<?php endif; ?>
							<?php endforeach; ?>
						</div>

							<div class="product-gallery__footer">
								<p class="text-block product-gallery__caption" aria-live="polite">
									<?php echo esc_html($ntronica_gallery[0]['caption']); ?>
								</p>
								<?php if ($ntronica_gallery_count > 1) : ?>
								<div class="slider-nav product-gallery__nav">
									<?php ntronica_slider_nav_button('prev', __('Previous view', 'ntronica'), true); ?>
									<p class="text-block slider-nav__fraction" aria-live="polite">01/<?php echo esc_html(sprintf('%02d', $ntronica_gallery_count)); ?></p>
									<?php ntronica_slider_nav_button('next', __('Next view', 'ntronica'), true); ?>
								</div>
								<?php endif; ?>
							</div>
					</div>
				</div>
			<?php endif; ?>
			<div class="col-12 col-md-6 product__summary">
				<?php if ($ntronica_intro) : ?>
					<p class="text-block product__intro"><?php echo esc_html($ntronica_intro); ?></p>
				<?php endif; ?>

				<div class="row product__summary-footer">
					<div class="col-12 col-xl-8">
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

						<a class="btn-box product__contact" href="<?php echo esc_url(ntronica_page_url('contacts')); ?>"><?php echo esc_html__('CONTACT US', 'ntronica'); ?></a>
					</div>
				</div>
			</div>


		</div>

		<?php get_template_part('components/templates-parts/product', 'content', array('sections' => array_filter((array) $ntronica_sections, static fn($section) => 'muted' !== ($section['appearance'] ?? 'plain')))); ?>
	</div>
</article>
<?php $ntronica_application = array_filter((array) $ntronica_sections, static fn($section) => 'muted' === ($section['appearance'] ?? 'plain')); ?>
<?php if ($ntronica_application) : ?>
	<section class="product-application">
		<div class="container"><?php get_template_part('components/templates-parts/product', 'content', array('sections' => $ntronica_application)); ?></div>
	</section>
<?php endif; ?>
