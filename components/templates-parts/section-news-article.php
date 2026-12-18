<?php

/**
 * Single news article.
 *
 * @package ntronica
 */

$ntronica_title = get_the_title();
$ntronica_crumbs = ntronica_get_news_article_crumbs();
$ntronica_lead = '';
$ntronica_image = '';

if (! post_password_required()) {
	// Only use the editor's excerpt. WordPress otherwise repeats the opening paragraph.
	if (has_excerpt()) {
		$ntronica_lead = trim(wp_strip_all_tags(get_the_excerpt(), true));
	}

	$ntronica_thumbnail_id = get_post_thumbnail_id();
	if ($ntronica_thumbnail_id) {
		$ntronica_alt = trim((string) get_post_meta($ntronica_thumbnail_id, '_wp_attachment_image_alt', true));
		$ntronica_image = wp_get_attachment_image(
			$ntronica_thumbnail_id,
			'full',
			false,
			array(
				'class'   => 'news-article__img',
				'alt'     => $ntronica_alt ?: ($ntronica_title ?: __('News', 'ntronica')),
				'loading' => 'lazy',
			)
		);
	}
}
?>
<article class="news-article">
	<div class="news-article__hero">
		<div class="container">
			<?php if ($ntronica_crumbs) : ?>
				<nav class="news-article__crumbs" aria-label="<?php echo esc_attr__('Breadcrumb', 'ntronica'); ?>">
					<?php ntronica_render_breadcrumbs($ntronica_crumbs); ?>
				</nav>
			<?php endif; ?>

			<div class="row">
				<div class="col-12 col-md-6">
					<h1 class="title news-article__title"><?php echo esc_html($ntronica_title); ?></h1>
					<time class="text-block news-article__date" datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>"><?php echo esc_html(get_the_date('d.m.Y')); ?></time>
					<?php if ('' !== $ntronica_lead) : ?>
						<p class="text-block-alternate news-article__lead"><?php echo esc_html($ntronica_lead); ?></p>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>

	<div class="news-article__body">
		<div class="container">
			<div class="row news-article__layout">
				<div class="col-12 <?php echo $ntronica_image ? 'col-md-6' : 'col-md-8'; ?> news-article__main">
					<div class="news-article__copy">
						<div class="text-block news-article__content">
							<?php the_content(); ?>
							<?php wp_link_pages(); ?>
						</div>
					</div>
					<div class="news-article__share-col">
						<button
							type="button"
							class="link-more news-article__share"
							data-title="<?php echo esc_attr__('SHARE THIS ARTICLE', 'ntronica'); ?>"
							aria-label="<?php echo esc_attr__('Share this article', 'ntronica'); ?>">
							<span><?php echo esc_html__('SHARE THIS ARTICLE', 'ntronica'); ?></span>
						</button>
					</div>
				</div>

				<?php if ($ntronica_image) : ?>
					<div class="col-12 col-md-6 news-article__media">
						<div class="news-article__figure">
							<?php echo $ntronica_image; ?>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</article>
