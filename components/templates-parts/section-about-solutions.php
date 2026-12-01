<?php

/**
 * About: Technological processes / solutions
 *
 * @package ntronica
 */

$ntronica_lead = get_field('about_solutions_lead');

$ntronica_lead = is_string($ntronica_lead) ? $ntronica_lead : '';

$ntronica_solutions = ntronica_get_catalog_groups();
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
				<li class="col-12 col-md-4">
					<?php
					get_template_part(
						'components/templates-parts/card',
						'product',
						array(
							'title'  => $ntronica_solution['title'],
							'url'    => $ntronica_solution['url'],
							'image'  => $ntronica_solution['image'],
							'disabled' => $ntronica_solution['disabled'],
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
