<?php

/**
 * Template Name: Technology page
 *
 * @package ntronica
 */

get_header();

$ntronica_tech_hero_title   = get_field('tech_hero_title');
$ntronica_tech_hero_tagline = get_field('tech_hero_tagline');
$ntronica_tech_hero_image   = get_field('tech_hero_image');

$ntronica_tech_hero_title   = is_string($ntronica_tech_hero_title) && '' !== $ntronica_tech_hero_title ? $ntronica_tech_hero_title : '';
$ntronica_tech_hero_tagline = is_string($ntronica_tech_hero_tagline) && '' !== $ntronica_tech_hero_tagline ? $ntronica_tech_hero_tagline : '';
$ntronica_tech_hero_image   = is_string($ntronica_tech_hero_image) && '' !== $ntronica_tech_hero_image ? $ntronica_tech_hero_image : IMG_PATH . '/technology/hero.webp';

$ntronica_media_category = ntronica_technology_media_category();
$ntronica_media_items = ntronica_query_to_items(ntronica_news_query($ntronica_media_category, -1), 'media');
?>

<?php
get_template_part(
	'components/templates-parts/section',
	'page-hero',
	array(
		'title'   => $ntronica_tech_hero_title,
		'image'   => $ntronica_tech_hero_image,
		'tagline' => $ntronica_tech_hero_tagline,
		'nav'     => ntronica_get_page_section_nav('technology'),
	)
);
?>
<?php get_template_part('components/templates-parts/section', 'tech-microchips'); ?>

<?php get_template_part('components/templates-parts/section', 'progress-slider'); ?>

<?php if (! empty($ntronica_media_items)) : ?>
<?php
get_template_part(
	'components/templates-parts/section',
	'media-publications',
	array(
		'items' => $ntronica_media_items,
	)
);
?>
<?php endif; ?>

<?php
get_footer();
