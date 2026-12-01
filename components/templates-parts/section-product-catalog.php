<?php

/**
 * Products: catalogue groups from product categories.
 *
 * A group with more than two children uses the full-width thin-films layout.
 * Other groups with children use a half column. A group without children is one card.
 *
 * @package ntronica
 */

$ntronica_groups = ntronica_get_catalog_tree();
$ntronica_intro  = get_field('products_intro');
?>
<section class="catalog">
	<div class="container">
		<?php if (is_array($ntronica_intro) && $ntronica_intro) : ?>
			<div class="row catalog__intro">
				<?php foreach ($ntronica_intro as $ntronica_row) : ?>
					<?php
					$ntronica_paragraph = is_array($ntronica_row) ? ($ntronica_row['paragraph'] ?? '') : '';
					?>
					<div class="col-12 col-md-6 text-block">
						<p><?php echo esc_html($ntronica_paragraph); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<div class="row catalog__groups">
			<?php foreach ($ntronica_groups as $ntronica_group) : ?>
				<?php
				$ntronica_children     = isset($ntronica_group['children']) && is_array($ntronica_group['children']) ? $ntronica_group['children'] : array();
				$ntronica_has_children = ! empty($ntronica_children);
				$ntronica_wide         = count($ntronica_children) > 2;
				if ($ntronica_wide) {
					$ntronica_columns       = 'col-12';
					$ntronica_intro_columns = 'col-12 col-md-6';
					$ntronica_card_columns  = 'col-6 col-md-3';
				} elseif ($ntronica_has_children) {
					$ntronica_columns       = 'col-12 col-md-6';
					$ntronica_intro_columns = 'col-12';
					$ntronica_card_columns  = 'col-6';
				} else {
					$ntronica_columns       = 'col-12 col-md-4';
					$ntronica_intro_columns = 'col-12';
					$ntronica_card_columns  = 'col-6';
				}
				$ntronica_group_intro = isset($ntronica_group['intro']) && is_array($ntronica_group['intro']) ? $ntronica_group['intro'] : array();
				?>
				<section class="<?php echo esc_attr($ntronica_columns); ?> catalog__group" id="<?php echo esc_attr($ntronica_group['anchor_id']); ?>">
					<?php if ($ntronica_has_children) : ?>
						<h2 class="title catalog__title"><?php echo esc_html($ntronica_group['title']); ?></h2>
						<?php if ($ntronica_group_intro) : ?>
							<div class="row catalog__description">
								<?php foreach ($ntronica_group_intro as $ntronica_index => $ntronica_row) : ?>
									<?php
									$ntronica_paragraph = is_array($ntronica_row) ? ($ntronica_row['paragraph'] ?? '') : '';
									$ntronica_text_class = 'text-block';
									if ($ntronica_wide && $ntronica_index > 0) {
										$ntronica_text_class = 'text-block-alternate';
									}
									?>
									<div class="<?php echo esc_attr($ntronica_intro_columns . ' ' . $ntronica_text_class); ?>">
										<p><?php echo esc_html($ntronica_paragraph); ?></p>
									</div>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
						<div class="row catalog__cards">
							<?php foreach ($ntronica_children as $ntronica_child) : ?>
								<div class="<?php echo esc_attr($ntronica_card_columns); ?>">
									<?php
									get_template_part(
										'components/templates-parts/card',
										'product',
										array(
											'title'    => $ntronica_child['title'],
											'url'      => $ntronica_child['url'],
											'image'    => $ntronica_child['image'],
											'disabled' => $ntronica_child['disabled'],
											'width'    => 461,
											'height'   => 307,
										)
									);
									?>
								</div>
							<?php endforeach; ?>
						</div>
					<?php else : ?>
						<?php
						get_template_part(
							'components/templates-parts/card',
							'product',
							array(
								'title'       => $ntronica_group['title'],
								'url'         => $ntronica_group['url'],
								'image'       => $ntronica_group['image'],
								'disabled'    => $ntronica_group['disabled'],
								'description' => $ntronica_group['summary'],
								'modifier'    => 'development',
							)
						);
						?>
					<?php endif; ?>
				</section>
			<?php endforeach; ?>
		</div>
	</div>
</section>
