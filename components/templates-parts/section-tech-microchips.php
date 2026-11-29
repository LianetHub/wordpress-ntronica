<?php

/**
 * Technology: All about microchips. Content is stored on each language's page in ACF.
 *
 * @package ntronica
 */

$ntronica_microchips_title = get_field('tech_microchips_title');
$ntronica_microchips_title = is_string($ntronica_microchips_title) ? $ntronica_microchips_title : '';
$ntronica_microchips_intro = array();
foreach (array('tech_microchips_intro_1', 'tech_microchips_intro_2', 'tech_microchips_intro_3') as $ntronica_field_name) {
	$ntronica_text = get_field($ntronica_field_name);
	$ntronica_microchips_intro[] = is_string($ntronica_text) ? $ntronica_text : '';
}
$ntronica_microchips_extra = get_field('tech_microchips_extra');
$ntronica_microchips_extra = is_string($ntronica_microchips_extra) ? $ntronica_microchips_extra : '';
$ntronica_has_microchips_extra = trim($ntronica_microchips_extra) !== '';
$ntronica_topics = get_field('tech_microchips_topics');
$ntronica_topics = is_array($ntronica_topics) ? $ntronica_topics : array();
?>
<section class="tech-microchips" id="microchips">
	<div class="container">
		<h2 class="tech-microchips__title title"><?php echo esc_html($ntronica_microchips_title); ?></h2>

		<div class="row tech-microchips__intro">
			<div class="col-12 col-md-6">
				<div class="text-block">
					<p><?php echo esc_html($ntronica_microchips_intro[0]); ?></p>
				</div>
			</div>
			<div class="col-12 col-md-6">
				<div class="text-block">
					<p><?php echo esc_html($ntronica_microchips_intro[1]); ?></p>
				</div>
			</div>
			<div class="col-12 col-md-6">
				<div class="text-block">
					<p><?php echo esc_html($ntronica_microchips_intro[2]); ?></p>
				</div>
			</div>
			<?php if ($ntronica_has_microchips_extra) : ?>
				<div class="col-12 col-md-6 tech-microchips__extra" id="microchips-extra">
					<div class="text-block">
						<p><?php echo esc_html($ntronica_microchips_extra); ?></p>
					</div>
				</div>
			<?php endif; ?>
		</div>

		<?php if ($ntronica_has_microchips_extra) : ?>
			<button class="link-more tech-microchips__more" type="button" data-default-text="<?php echo esc_attr(ntronica_ui_text('Show more')); ?>" data-expanded-text="<?php echo esc_attr(ntronica_ui_text('Show less')); ?>" data-title="<?php echo esc_attr(ntronica_ui_text('Show more')); ?>" aria-expanded="false" aria-controls="microchips-extra" hidden><span><?php echo esc_html(ntronica_ui_text('Show more')); ?></span></button>
		<?php endif; ?>

		<div class="row tech-microchips__cards" id="microchip-topics">
			<?php foreach ($ntronica_topics as $ntronica_topic) : ?>
				<div class="col-12 col-md-6">
					<div class="tech-microchips__card">
						<h3 class="subtitle fs-italic tech-microchips__heading"><?php echo esc_html($ntronica_topic['title'] ?? ''); ?></h3>
						<ul class="feature-list">
							<li><?php echo esc_html($ntronica_topic['text'] ?? ''); ?></li>
						</ul>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>