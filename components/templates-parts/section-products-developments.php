<?php

/**
 * Russian Products layout: introduction and three development areas.
 * Content uses the existing Products ACF fields.
 *
 * @package ntronica
 */
$ntronica_lines = isset($args['lines']) && is_array($args['lines']) ? $args['lines'] : array();
?>
<section class="products-developments">
	<div class="container">
		<div class="row products-developments__intro">
			<?php foreach (array('intro_c1', 'intro_c2') as $ntronica_intro_key) : ?>
				<div class="col-12 col-md-6 text-block">
					<p><?php echo esc_html($args[$ntronica_intro_key] ?? ''); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="row products-developments__cards">
			<?php foreach ($ntronica_lines as $ntronica_line) :
				$ntronica_item = $ntronica_line['items'][0] ?? array();
				$ntronica_title = $ntronica_line['title'] ?? '';
				$ntronica_anchor = sanitize_title($ntronica_line['anchor_id'] ?? '');
				if ('' === trim($ntronica_title) || '' === $ntronica_anchor) {
					continue;
				}
			?>
				<div class="col-12 col-md-4 products-developments__col" id="<?php echo esc_attr($ntronica_anchor); ?>">
					<?php get_template_part('components/templates-parts/card', 'product', array(
						'title'       => $ntronica_title,
						'url'         => ntronica_get_product_category_url($ntronica_anchor),
						'image'       => ntronica_get_product_group_image($ntronica_anchor, $ntronica_line['preview_image'] ?? ''),
						'image_alt'   => $ntronica_item['alt'] ?? $ntronica_title,
						'description' => $ntronica_line['text'] ?? '',
						'modifier'    => 'development',
					)); ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
