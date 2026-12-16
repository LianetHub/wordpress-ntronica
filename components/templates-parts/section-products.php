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
$ntronica_link_url  = is_string($ntronica_link_url) ? ntronica_local_page_link($ntronica_link_url, 'products') : '';
$ntronica_link_text = is_string($ntronica_link_text) && '' !== $ntronica_link_text ? $ntronica_link_text : '';

$ntronica_products = ntronica_get_catalog_groups();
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
				<li class="col-12 col-md-4">
					<?php
					get_template_part(
						'components/templates-parts/card',
						'product',
						array(
							'title'  => $ntronica_product['title'],
							'url'    => $ntronica_product['url'],
							'image'  => $ntronica_product['image'],
							'disabled' => $ntronica_product['disabled'],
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
