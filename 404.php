<?php

/**
 * 404 template
 *
 * @package ntronica
 */

get_header();
?>

<section class="utility" aria-label="<?php echo esc_attr__('Error 404', 'ntronica'); ?>">
	<div class="container">
		<div class="row">
			<div class="col-12 col-md-6">
				<h1 class="title-md utility__title"><?php echo esc_html__('Error 404', 'ntronica'); ?></h1>
				<p class="text-block utility__text"><?php echo esc_html__('Sorry, we can’t find the page you are looking for. It may have been moved, deleted or the address may be incorrect', 'ntronica'); ?></p>
				<a class="link-more utility__link" href="<?php echo esc_url(home_url('/')); ?>" data-title="<?php echo esc_attr__('BACK TO HOMEPAGE', 'ntronica'); ?>">
					<span><?php echo esc_html__('BACK TO HOMEPAGE', 'ntronica'); ?></span>
				</a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
