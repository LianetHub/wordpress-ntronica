<?php

/**
 * Single product: Machine Characteristics.
 *
 * The "Parameter" column stays put; the product columns are Swiper slides.
 * Data is loaded from ACF fields.
 *
 * @package ntronica
 */

$ntronica_product_id = get_the_ID();
$ntronica_spec_rows  = get_field('product_spec_rows');
if (! is_array($ntronica_spec_rows)) {
	$ntronica_spec_rows = array();
}

$ntronica_spec_columns = array();

$ntronica_product_title  = get_the_title();
$ntronica_product_values = array();
foreach ($ntronica_spec_rows as $ntronica_row) {
	$ntronica_product_values[] = isset($ntronica_row['value']) ? $ntronica_row['value'] : '';
}
$ntronica_spec_columns[] = array(
	'id'     => $ntronica_product_id,
	'url'    => get_permalink($ntronica_product_id),
	'title'  => $ntronica_product_title,
	'values' => $ntronica_product_values,
);

$ntronica_category = ntronica_get_primary_product_category($ntronica_product_id);
if ($ntronica_category) {
	$ntronica_sibling_query = new WP_Query(
		array(
			'post_type'      => 'product',
			'posts_per_page' => 5,
			'post__not_in'   => array($ntronica_product_id),
			'orderby'        => 'title',
			'order'          => 'ASC',
			'tax_query'      => array(
				array(
					'taxonomy' => 'product_category',
					'field'    => 'term_id',
					'terms'    => $ntronica_category->term_id,
					'include_children' => false,
				),
			),
		)
	);

	if ($ntronica_sibling_query->have_posts()) {
		while ($ntronica_sibling_query->have_posts()) {
			$ntronica_sibling_query->the_post();
			$ntronica_sibling_id   = get_the_ID();
			$ntronica_sibling_rows = get_field('product_spec_rows', $ntronica_sibling_id);

			if (is_array($ntronica_sibling_rows) && array_column($ntronica_sibling_rows, 'label') === array_column($ntronica_spec_rows, 'label')) {
				$ntronica_sibling_values = array();
				foreach ($ntronica_sibling_rows as $ntronica_sibling_row) {
					$ntronica_sibling_values[] = isset($ntronica_sibling_row['value']) ? $ntronica_sibling_row['value'] : '';
				}
				$ntronica_spec_columns[] = array(
					'id'     => $ntronica_sibling_id,
					'url'    => get_permalink($ntronica_sibling_id),
					'title'  => get_the_title(),
					'values' => $ntronica_sibling_values,
				);
			}
		}
		wp_reset_postdata();
	}
}
?>
<?php if (! empty($ntronica_spec_rows)) : ?>
	<section class="product-specs">
		<div class="container">
			<h2 class="title product-specs__title"><?php echo esc_html(ntronica_ui_text('Machine Characteristics')); ?></h2>

			<?php if (1 === count($ntronica_spec_columns)) : ?>
				<div class="row product-specs__pairs">
					<?php $ntronica_spec_group_size = (int) ceil(count($ntronica_spec_rows) / 2); ?>
					<?php foreach (array_chunk($ntronica_spec_rows, $ntronica_spec_group_size) as $ntronica_spec_chunk) : ?>
						<div class="col-12 col-md-6">
							<table class="product-content__table text-block<?php echo count($ntronica_spec_chunk) < $ntronica_spec_group_size ? ' product-specs__table--short' : ''; ?>">
								<thead>
									<tr>
										<th scope="col"><span><?php echo esc_html(ntronica_ui_text('Parameter')); ?></span></th>
										<th scope="col"><span><?php echo esc_html(ntronica_ui_text('Value')); ?></span></th>
									</tr>
								</thead>
								<tbody><?php foreach ($ntronica_spec_chunk as $ntronica_row) : ?><tr>
											<th scope="row"><span><?php echo esc_html($ntronica_row['label']); ?></span></th>
											<td><span><?php echo esc_html($ntronica_row['value']); ?></span></td>
										</tr><?php endforeach; ?></tbody>
							</table>
						</div>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<div class="row product-specs__layout">
					<div class="col-5 col-md-4 col-xxl-3 product-specs__labels">
						<p class="product-specs__col-title"><span><?php echo esc_html(ntronica_ui_text('Parameter')); ?></span></p>

						<?php foreach ($ntronica_spec_rows as $ntronica_row) : ?>
							<p data-spec-key="<?php echo esc_attr(sanitize_title($ntronica_row['label'])); ?>" class="text-block product-specs__cell product-specs__label<?php echo ! empty($ntronica_row['tall']) ? ' product-specs__cell--tall' : ''; ?>">
								<span><?php echo esc_html($ntronica_row['label']); ?></span>
							</p>
						<?php endforeach; ?>
					</div>

					<div class="col-7 col-md-8 col-xxl-9 product-specs__columns">
						<div class="swiper product-specs__slider">
							<div class="swiper-wrapper">
								<?php foreach ($ntronica_spec_columns as $ntronica_index => $ntronica_column) : ?>
									<div class="swiper-slide product-specs__column<?php echo $ntronica_column['id'] === $ntronica_product_id ? ' product-specs__column--current' : ''; ?>" data-product-id="<?php echo esc_attr($ntronica_column['id']); ?>">
										<p class="product-specs__col-title"><span><?php if ($ntronica_column['id'] === $ntronica_product_id) : ?><?php echo esc_html($ntronica_column['title']); ?><?php else : ?><a href="<?php echo esc_url($ntronica_column['url']); ?>"><?php echo esc_html($ntronica_column['title']); ?></a><?php endif; ?></span></p>

										<?php foreach ($ntronica_column['values'] as $ntronica_row_index => $ntronica_value) : ?>
											<?php $ntronica_tall = ! empty($ntronica_spec_rows[$ntronica_row_index]['tall']); ?>
											<p data-spec-key="<?php echo esc_attr(sanitize_title($ntronica_spec_rows[$ntronica_row_index]['label'])); ?>" class="text-block product-specs__cell product-specs__value<?php echo $ntronica_tall ? ' product-specs__cell--tall' : ''; ?>">
												<span><?php echo esc_html($ntronica_value); ?></span>
											</p>
										<?php endforeach; ?>
									</div>
								<?php endforeach; ?>
							</div>

							<?php if (count($ntronica_spec_columns) > 1) : ?>
								<div class="product-specs__nav">
									<?php ntronica_slider_nav_button('prev', ntronica_ui_text('Previous machine')); ?>
									<?php ntronica_slider_nav_button('next', ntronica_ui_text('Next machine')); ?>
								</div>
							<?php endif; ?>
						</div>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>
