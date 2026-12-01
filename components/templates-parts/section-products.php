<?php

/**
 * Section: Products
 *
 * @package ntronica
 */

$ntronica_title      = get_field('products_title');
$ntronica_lead       = get_field('products_lead');
$ntronica_link_url   = get_field('products_link_url');
$ntronica_link_text  = get_field('products_link_text');

$ntronica_title     = is_string($ntronica_title) && '' !== $ntronica_title ? $ntronica_title : '';
$ntronica_lead      = is_string($ntronica_lead) ? $ntronica_lead : '';
$ntronica_link_url  = is_string($ntronica_link_url) && '' !== $ntronica_link_url ? $ntronica_link_url : '';
$ntronica_link_text = is_string($ntronica_link_text) && '' !== $ntronica_link_text ? $ntronica_link_text : '';

$ntronica_categories = get_terms(array(
	'taxonomy'   => 'product_category',
	'hide_empty' => false,
	'orderby'    => 'name',
	'order'      => 'ASC',
));
$ntronica_products = is_array(get_field('products_items')) ? get_field('products_items') : array();
$ntronica_category_urls = array();
$ntronica_term_images = array();
if (! is_wp_error($ntronica_categories)) {
	foreach ($ntronica_categories as $ntronica_cat) {
		$ntronica_cat_url = get_term_link($ntronica_cat);
		$ntronica_category_urls[] = $ntronica_cat_url;
		$ntronica_cat_image = get_field('category_image', 'product_category_' . $ntronica_cat->term_id);
		$ntronica_term_images[$ntronica_cat_url] = is_string($ntronica_cat_image) ? $ntronica_cat_image : '';
	}
}
// Ignore legacy placeholder cards that link back to the same page.
$ntronica_products = array_filter($ntronica_products, function ($item) use ($ntronica_category_urls) {
	return in_array($item['url'] ?? '', $ntronica_category_urls, true);
});
// ACF owns the card order, photographs and links; terms remain the empty-field fallback.
if (! $ntronica_products && ! is_wp_error($ntronica_categories)) {
	foreach ($ntronica_categories as $ntronica_cat) {
		$ntronica_cat_url = get_term_link($ntronica_cat);
		$ntronica_cat_image = get_field('category_image', 'product_category_' . $ntronica_cat->term_id);
		$ntronica_products[] = array(
			'title' => $ntronica_cat->name,
			'url'   => $ntronica_cat_url,
			'image' => is_string($ntronica_cat_image) ? $ntronica_cat_image : '',
		);
	}
}
?>
<section class="products" id="products">
	<div class="container">
		<h2 class="title products__title"><?php echo esc_html($ntronica_title); ?></h2>
		<?php if ('' !== $ntronica_lead) : ?>
		<p class="text-block products__lead"><?php echo esc_html($ntronica_lead); ?></p>
		<?php endif; ?>

		<?php if ($ntronica_products) : ?>
		<ul class="row products__grid">
			<?php foreach ($ntronica_products as $ntronica_product) : ?>
				<?php
				$ntronica_cat_url   = $ntronica_product['url'] ?? '';
				$ntronica_cat_title = $ntronica_product['title'] ?? '';
				$ntronica_cat_image = $ntronica_product['image'] ?? '';
				if ('' === $ntronica_cat_image && isset($ntronica_term_images[$ntronica_cat_url])) {
					$ntronica_cat_image = $ntronica_term_images[$ntronica_cat_url];
				}
				?>
				<li class="col-12 col-md-4">
					<?php
					get_template_part(
						'components/templates-parts/card',
						'product',
						array(
							'title'  => $ntronica_cat_title,
							'url'    => is_string($ntronica_cat_url) ? $ntronica_cat_url : '',
							'image'  => '' !== $ntronica_cat_image ? $ntronica_cat_image : IMG_PATH . '/home/product-thin-films.webp',
							'width'  => 622,
							'height' => 414,
						)
					);
					?>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php endif; ?>

		<?php if ('' !== $ntronica_link_url && '' !== $ntronica_link_text) : ?>
		<div class="products__more">
			<a class="link-more" href="<?php echo esc_url($ntronica_link_url); ?>" data-title="<?php echo esc_attr($ntronica_link_text); ?>">
				<span><?php echo esc_html($ntronica_link_text); ?></span>
			</a>
		</div>
		<?php endif; ?>
	</div>
</section>
