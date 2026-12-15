<?php

/**
 * Product category: real products via WP_Query.
 *
 * @package ntronica
 */

get_header();
$ntronica_category      = get_queried_object();
$ntronica_category_name = ntronica_term_name($ntronica_category);
$ntronica_children      = ntronica_get_catalog_tree($ntronica_category->term_id);

$ntronica_products_query = new WP_Query(
	array(
		'post_type'      => 'product',
		'posts_per_page' => -1,
		'orderby'        => array('menu_order' => 'ASC', 'title' => 'ASC'),
		'order'          => 'ASC',
		'tax_query'      => array(
			array(
				'taxonomy' => 'product_category',
				'field'    => 'slug',
				'terms'    => $ntronica_category->slug,
				'include_children' => false,
			),
		),
	)
);

$ntronica_intro_paragraphs = get_field('product_category_intro', 'product_category_' . $ntronica_category->term_id);
if (! is_array($ntronica_intro_paragraphs)) {
	$ntronica_intro_paragraphs = array();
}

$ntronica_category_image = get_field('category_image', 'product_category_' . $ntronica_category->term_id);
$ntronica_category_image = is_string($ntronica_category_image) ? $ntronica_category_image : '';
?>
<section class="product-category" aria-labelledby="product-category-title">
	<div class="container">
		<h1 class="title product-category__title" id="product-category-title"><?php echo esc_html($ntronica_category_name); ?></h1>
		<?php if (! empty($ntronica_intro_paragraphs)) : ?>
			<div class="row product-category__intro">
				<?php foreach ($ntronica_intro_paragraphs as $ntronica_row) : ?>
					<?php $ntronica_paragraph = is_array($ntronica_row) ? ($ntronica_row['paragraph'] ?? '') : ''; ?>
					<?php if ('' !== $ntronica_paragraph) : ?>
						<div class="col-12 col-md-6">
							<p class="text-block"><?php echo nl2br(esc_html($ntronica_paragraph)); ?></p>
						</div>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<?php if ($ntronica_children) : ?>
			<div class="row product-category__grid">
				<?php foreach ($ntronica_children as $ntronica_child) : ?>
					<div class="col-12 col-md-6 col-xl-3">
						<?php
						get_template_part(
							'components/templates-parts/card',
							'product',
							array(
								'title'    => $ntronica_child['title'],
								'url'      => $ntronica_child['url'],
								'image'    => $ntronica_child['image'],
								'disabled' => $ntronica_child['disabled'],
							)
						);
						?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<?php if ($ntronica_products_query->have_posts()) : ?>
			<div class="row product-category__grid">
				<?php while ($ntronica_products_query->have_posts()) : $ntronica_products_query->the_post(); ?>
					<?php
					$ntronica_product_id    = get_the_ID();
					$ntronica_product_title = get_the_title();
					$ntronica_product_url   = get_permalink();
					$ntronica_product_image = get_the_post_thumbnail_url($ntronica_product_id, 'large');
					$ntronica_product_image = is_string($ntronica_product_image) ? $ntronica_product_image : '';
					?>
					<div class="col-12 col-md-6 col-xl-3">
						<?php
						get_template_part('components/templates-parts/card', 'product', array(
							'title'    => $ntronica_product_title,
							'url'      => $ntronica_product_url,
							'image'    => $ntronica_product_image,
							'image_id' => get_post_thumbnail_id($ntronica_product_id),
							'image_alt' => $ntronica_product_title,
							'width'    => 1351,
							'height'   => 1351,
							'modifier' => 'category',
							'description' => get_field('product_tagline', $ntronica_product_id) ?: '',
						));
						?>
					</div>
				<?php endwhile;
				wp_reset_postdata(); ?>
			</div>
		<?php elseif (! $ntronica_children) : ?>
			<div class="product-category__empty">
				<p class="text-block"><?php echo esc_html__('No products found in this category.', 'ntronica'); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php get_footer();
