<?php

/**
 * Section: Open positions — powered by WP_Query
 *
 * @package ntronica
 */

$ntronica_title = get_field('vacancies_title', 'option');
$ntronica_title = is_string($ntronica_title) && '' !== $ntronica_title ? $ntronica_title : '';

$ntronica_query = new WP_Query(array(
	'post_type'      => 'vacancy',
	'post_status'    => 'publish',
	'posts_per_page' => -1,
	'no_found_rows'  => true,
	'orderby'        => 'date',
	'order'          => 'DESC',
));
$ntronica_empty = ! $ntronica_query->have_posts();

?>
<section class="vacancies<?php echo $ntronica_empty ? ' is-empty' : ''; ?>" id="careers">
	<div class="container">
		<h2 class="title<?php echo $ntronica_empty ? ' title--vacancies-empty' : ''; ?> vacancies__title">
			<?php echo esc_html($ntronica_title); ?>
		</h2>

		<?php if ($ntronica_query->have_posts()) : ?>
		<div class="row vacancies__grid">
			<?php while ($ntronica_query->have_posts()) : $ntronica_query->the_post(); ?>
				<div class="col-12 col-md-4">
					<a href="<?php the_permalink(); ?>" class="vacancy-card">
						<span class="text-block vacancy-card__date"><?php echo esc_html(get_the_date()); ?></span>
						<span class="subtitle vacancy-card__title"><?php the_title(); ?></span>
						<span class="text-lead vacancy-card__excerpt"><?php echo esc_html(get_field('vacancy_excerpt')); ?></span>
					</a>
				</div>
			<?php endwhile; ?>
		</div>
		<?php else : ?>
		<div class="row vacancies__empty">
			<?php foreach (array('vacancies_empty_text', 'vacancies_empty_invitation') as $ntronica_field) :
				$ntronica_text = get_field($ntronica_field, 'option');
				if (! is_string($ntronica_text) || '' === trim($ntronica_text)) {
					continue;
				}
				?>
				<div class="col-12 col-md-6">
					<p class="text-block text-block--vacancies-empty"><?php echo nl2br(esc_html($ntronica_text)); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>

		<?php wp_reset_postdata(); ?>
	</div>
</section>
