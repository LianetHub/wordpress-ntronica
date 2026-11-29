<?php
/** Structured installation composition, maintained in the product's existing ACF sections. */
foreach (get_field('product_sections') ?: array() as $ntronica_section) :
	if (empty($ntronica_section['modules'])) { continue; }
	?>
	<section class="product-modules">
		<div class="container">
			<h2 class="title product-modules__title"><?php echo esc_html($ntronica_section['title']); ?></h2>
			<div class="row product-modules__grid">
				<?php foreach ($ntronica_section['modules'] as $ntronica_module) : ?>
					<div class="col-12 col-md-6">
						<h3 class="subtitle fs-italic product-modules__heading"><?php echo esc_html($ntronica_module['title']); ?></h3>
						<p class="text-block-alternate product-modules__text"><?php echo esc_html($ntronica_module['text']); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endforeach; ?>
