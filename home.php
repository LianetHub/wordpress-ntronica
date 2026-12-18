<?php

/**
 * Blog posts index — News
 *
 * Assign this in Settings → Reading → Posts page.
 *
 * @package ntronica
 */

get_header();

$ntronica_news    = ntronica_news_status();
$ntronica_blog_id = $ntronica_news['page_id'];

// Hero fields: ACF override → page title → fallback.
$ntronica_title   = $ntronica_blog_id ? get_the_title($ntronica_blog_id) : __('News', 'ntronica');
$ntronica_tagline = $ntronica_blog_id ? get_the_excerpt($ntronica_blog_id) : '';
$ntronica_image   = IMG_PATH . '/news/hero.webp';

$ntronica_acf_hero_title   = $ntronica_blog_id ? get_field('news_hero_title', $ntronica_blog_id) : null;
$ntronica_acf_hero_tagline = $ntronica_blog_id ? get_field('news_hero_tagline', $ntronica_blog_id) : null;
$ntronica_acf_hero_image   = $ntronica_blog_id ? get_field('news_hero_image', $ntronica_blog_id) : null;

if (is_string($ntronica_acf_hero_title) && '' !== $ntronica_acf_hero_title) {
	$ntronica_title = $ntronica_acf_hero_title;
}

if (is_string($ntronica_acf_hero_tagline) && '' !== $ntronica_acf_hero_tagline) {
	$ntronica_tagline = $ntronica_acf_hero_tagline;
}

if (is_string($ntronica_acf_hero_image) && '' !== $ntronica_acf_hero_image) {
	$ntronica_image = $ntronica_acf_hero_image;
} elseif ($ntronica_blog_id && has_post_thumbnail($ntronica_blog_id)) {
	$ntronica_thumb = get_the_post_thumbnail_url($ntronica_blog_id, 'full');
	if ($ntronica_thumb) {
		$ntronica_image = $ntronica_thumb;
	}
}

get_template_part(
	'components/templates-parts/section',
	'page-hero',
	array(
		'title'   => $ntronica_title,
		'image'   => $ntronica_image,
		'tagline' => $ntronica_tagline,
		'nav'     => ntronica_get_page_section_nav('news'),
	)
);

$ntronica_feed_titles = array(
	'events' => __('Events & news', 'ntronica'),
	'press'  => __('Press releases', 'ntronica'),
);

foreach ($ntronica_feed_titles as $ntronica_key => $ntronica_heading) {
	if (! $ntronica_news['visible'][$ntronica_key]) {
		continue;
	}

	$ntronica_category = $ntronica_news['categories'][$ntronica_key];
	$ntronica_lead = get_field("news_{$ntronica_key}_lead", $ntronica_blog_id);
	$ntronica_items = ntronica_query_to_items(ntronica_news_query($ntronica_category, 8), 'feed');
	get_template_part(
		'components/templates-parts/section',
		'news-feed',
		array(
			'id'       => $ntronica_key,
			'title'    => $ntronica_heading,
			'lead'     => is_string($ntronica_lead) && '' !== $ntronica_lead
				? $ntronica_lead
				: ntronica_get_category_lead_by_id($ntronica_category, ''),
			'modifier' => 'press' === $ntronica_key ? 'press' : '',
			'items'    => $ntronica_items,
		)
	);
}

if ($ntronica_news['visible']['media']) {
	$ntronica_media_query = ntronica_news_query($ntronica_news['categories']['media'], -1);
	get_template_part(
		'components/templates-parts/section',
		'media-publications',
		array('items' => ntronica_query_to_items($ntronica_media_query, 'media'))
	);
}

get_footer();
