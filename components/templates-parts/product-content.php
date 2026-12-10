<?php

$ntronica_sections = $args['sections'] ?? array();
if (! is_array($ntronica_sections)) {
	return;
}
$ntronica_sections = array_filter($ntronica_sections, static function ($section) {
	return is_array($section) && empty($section['modules']) && (! empty($section['title']) || ! empty($section['subtitle']) || ! empty($section['text']) || ! empty($section['text_right']) || ! empty($section['items']) || ! empty($section['images']) || ! empty($section['tables']));
});
if (! $ntronica_sections) {
	return;
}
$ntronica_inline_tags = array('strong' => array(), 'em' => array(), 'sub' => array(), 'sup' => array(), 'br' => array());
?>
<div class="row product-content<?php echo 'wide' === (reset($ntronica_sections)['list_indent'] ?? '') ? ' product-content--spacious' : ''; ?>">
	<?php foreach ($ntronica_sections as $ntronica_section) : ?>
		<?php
		if (! is_array($ntronica_section) || ! empty($ntronica_section['modules'])) {
			continue;
		}
		$ntronica_width = $ntronica_section['width'] ?? 'full';
		$ntronica_half = in_array($ntronica_width, array('half', 'half_row'), true);
		$ntronica_main_heading = 'main' === ($ntronica_section['heading_style'] ?? 'sub');
		$ntronica_classes = 'col-12' . ($ntronica_half ? ' col-md-6' : '') . ' product-content__section';
		$ntronica_panel_tables = array_filter(($ntronica_section['tables'] ?? array()) ?: array(), static function ($table) {
			return 'layers' === ($table['appearance'] ?? '');
		});
		$ntronica_panel_images = array_filter(($ntronica_section['images'] ?? array()) ?: array(), static function ($figure) {
			return 'gray' === ($figure['frame'] ?? '');
		});
		if ($ntronica_panel_tables || $ntronica_panel_images) {
			$ntronica_classes .= ' product-content__section--panels';
		}
		$ntronica_tablet_position = $ntronica_section['tablet_position'] ?? 'auto';
		if ($ntronica_half && in_array($ntronica_tablet_position, array('left', 'right', 'full'), true)) {
			$ntronica_classes .= ' product-content__section--tablet-' . $ntronica_tablet_position;
		}
		if ('half_row' === $ntronica_width) {
			$ntronica_classes .= ' product-content__section--own-row';
		}
		if ('wide' === ($ntronica_section['list_indent'] ?? '')) {
			$ntronica_classes .= ' product-content__section--wide-list';
		}
		if ('compact' === ($ntronica_section['spacing_before'] ?? '')) {
			$ntronica_classes .= ' product-content__section--compact';
		}
		if ('related' === ($ntronica_section['spacing_before'] ?? '')) {
			$ntronica_classes .= ' product-content__section--related';
		}
		if ('illustration' === ($ntronica_section['spacing_before'] ?? '')) {
			$ntronica_classes .= ' product-content__section--illustration';
		}
		if ('heading' === ($ntronica_section['image_alignment'] ?? '')) {
			$ntronica_classes .= ' product-content__section--below-heading';
		}
		if (! empty($ntronica_section['two_line_heading'])) {
			$ntronica_classes .= ' product-content__section--two-line-heading';
		}
		?>
		<section class="<?php echo esc_attr($ntronica_classes); ?>">
			<?php if (! empty($ntronica_section['title'])) : ?>
				<h2 class="<?php echo $ntronica_main_heading ? 'title' : 'subtitle fs-italic'; ?> product__subtitle"><?php echo esc_html($ntronica_section['title']); ?></h2>
			<?php endif; ?>
			<?php if (! empty($ntronica_section['subtitle'])) : ?><h3 class="subtitle fs-italic product-content__subtitle"><?php echo wp_kses($ntronica_section['subtitle'], $ntronica_inline_tags); ?></h3><?php endif; ?>
			<?php if (! empty($ntronica_section['text_right'])) : ?>
				<div class="row product-content__text-columns">
					<div class="col-12 col-md-6">
						<p class="text-block product__section-text"><?php echo wp_kses($ntronica_section['text'] ?? '', $ntronica_inline_tags); ?></p>
					</div>
					<div class="col-12 col-md-6">
						<p class="text-block product__section-text"><?php echo wp_kses($ntronica_section['text_right'], $ntronica_inline_tags); ?></p>
					</div>
				</div>
			<?php elseif (! empty($ntronica_section['text'])) : ?><p class="text-block product__section-text"><?php echo wp_kses($ntronica_section['text'], $ntronica_inline_tags); ?></p><?php endif; ?>
			<?php if (! empty($ntronica_section['items'])) : ?>
				<?php
				$ntronica_list_columns = ! $ntronica_half && 'two' === ($ntronica_section['list_columns'] ?? 'one') ? 2 : 1;
				$ntronica_items = $ntronica_section['items'];
				$ntronica_break = (int) ($ntronica_section['list_first_column_count'] ?? 0);
				if ($ntronica_break < 1 || $ntronica_break >= count($ntronica_items)) {
					$ntronica_break = (int) ceil(count($ntronica_items) / 2);
				}
				$ntronica_lists = 2 === $ntronica_list_columns ? array(array_slice($ntronica_items, 0, $ntronica_break), array_slice($ntronica_items, $ntronica_break)) : array($ntronica_items);
				?>
				<div class="row product-content__lists">
					<?php foreach ($ntronica_lists as $ntronica_list) : ?>
						<div class="col-12<?php echo 2 === $ntronica_list_columns ? ' col-md-6' : ''; ?>">
							<ul class="feature-list product-content__list">
								<?php foreach ($ntronica_list as $ntronica_item) : ?>
									<?php if ('' !== ($ntronica_item['text'] ?? '')) : ?><li><?php echo wp_kses($ntronica_item['text'], $ntronica_inline_tags); ?></li><?php endif; ?>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<?php foreach (($ntronica_section['tables'] ?? array()) ?: array() as $ntronica_table) : ?>
				<?php get_template_part('components/templates-parts/product', 'content-table', array('table' => $ntronica_table)); ?>
			<?php endforeach; ?>
			<?php if (! empty($ntronica_section['images'])) : ?>
				<div class="row product-content__figures">
					<?php foreach ($ntronica_section['images'] as $ntronica_figure) : ?>
						<?php
						$ntronica_image_id = (int) ($ntronica_figure['image'] ?? 0);
						$ntronica_image_url = wp_get_attachment_image_url($ntronica_image_id, 'full');
						if (! $ntronica_image_url) {
							continue;
						}
						$ntronica_image_columns = (int) ($ntronica_section['image_columns'] ?? 1);
						$ntronica_image_class = array(1 => 'col-12', 2 => 'col-12 col-md-6', 3 => 'col-12 col-md-4', 4 => 'col-6 col-md-3')[$ntronica_image_columns] ?? 'col-12';
						$ntronica_image_frame = in_array($ntronica_figure['frame'] ?? '', array('black', 'gray'), true) ? $ntronica_figure['frame'] : '';
						?>
						<figure class="<?php echo esc_attr($ntronica_image_class); ?> product-content__figure<?php echo ! empty($ntronica_figure['statistics']) ? ' product-content__figure--statistics' : ''; ?>">
							<div class="product-content__plot<?php echo $ntronica_image_frame ? ' product-content__plot--' . esc_attr($ntronica_image_frame) : ''; ?>">
								<?php if (! empty($ntronica_figure['axis_y'])) : ?><span class="product-content__axis-y text-block"><?php echo esc_html($ntronica_figure['axis_y']); ?></span><?php endif; ?>
								<a class="product__image-link" href="<?php echo esc_url($ntronica_image_url); ?>" data-fancybox="product-images">
									<?php echo ntronica_product_image($ntronica_image_id, array(
										'class' => 'product__micrograph',
										'alt' => $ntronica_figure['alt'] ?? '',
										'loading' => 'lazy',
										'sizes' => ntronica_product_image_sizes('figure', array(
											'columns' => $ntronica_image_columns,
											'half' => $ntronica_half,
											'tablet_full' => $ntronica_half && 'full' === $ntronica_tablet_position,
										)),
									), 'figure'); ?>
								</a>
								<?php if (! empty($ntronica_figure['axis_x'])) : ?><span class="product-content__axis-x text-block"><?php echo esc_html($ntronica_figure['axis_x']); ?></span><?php endif; ?>
							</div>
							<?php if (! empty($ntronica_figure['caption'])) : ?><figcaption class="<?php echo 'heading' === ($ntronica_figure['caption_style'] ?? '') ? 'subtitle' : 'text-block'; ?> product-content__caption"><?php echo esc_html($ntronica_figure['caption']); ?></figcaption><?php endif; ?>
							<?php if (! empty($ntronica_figure['statistics'])) : ?>
								<dl class="product-content__statistics text-block">
									<?php foreach ($ntronica_figure['statistics'] as $ntronica_stat) : ?>
										<div>
											<dt><?php echo esc_html($ntronica_stat['label'] ?? ''); ?></dt>
											<dd><?php echo esc_html($ntronica_stat['value'] ?? ''); ?></dd>
										</div>
									<?php endforeach; ?>
								</dl>
							<?php endif; ?>
						</figure>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</section>
	<?php endforeach; ?>
</div>
