<?php

/**
 * About: Technological processes / solutions
 *
 * @package ntronica
 */

$ntronica_lead = get_field('about_solutions_lead');

$ntronica_lead = is_string($ntronica_lead) ? $ntronica_lead : '';

$ntronica_categories = get_terms(array(
	'taxonomy'   => 'product_category',
	'hide_empty' => false,
	'orderby'    => 'name',
	'order'      => 'ASC',
));
$ntronica_solutions = get_field('about_solutions_items') ?: array();
$ntronica_category_urls = array();
if (! is_wp_error($ntronica_categories)) {
	foreach ($ntronica_categories as $ntronica_cat) {
		$ntronica_category_urls[] = get_term_link($ntronica_cat);
	}
}
// Ignore legacy placeholder cards that link back to the About page itself.
$ntronica_solutions = array_filter($ntronica_solutions, function ($item) use ($ntronica_category_urls) {
	return in_array($item['url'] ?? '', $ntronica_category_urls, true);
});
// ACF owns the card order, photographs and links; terms remain the empty-field fallback.
if (! $ntronica_solutions && ! is_wp_error($ntronica_categories)) {
	foreach ($ntronica_categories as $ntronica_cat) {
		$ntronica_solutions[] = array('title' => $ntronica_cat->name, 'url' => get_term_link($ntronica_cat), 'image' => '');
	}
}
?>
<section class="about-solutions" id="solutions">
	<div class="container">
		<div class="row about-solutions__intro">
			<div class="col-md-6">
				<h2 class="about-solutions__lead"><?php echo esc_html($ntronica_lead); ?></h2>
			</div>
		</div>

		<?php if ($ntronica_solutions) : ?>
		<ul class="row about-solutions__grid">
			<?php foreach ($ntronica_solutions as $ntronica_solution) : ?>
				<?php
				$ntronica_cat_url   = $ntronica_solution['url'] ?? '';
				$ntronica_cat_title = $ntronica_solution['title'] ?? '';
				$ntronica_cat_image = $ntronica_solution['image'] ?? '';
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
	</div>
</section>
