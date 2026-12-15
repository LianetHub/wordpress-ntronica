<?php

/**
 * News page template
 *
 * @package ntronica
 */

get_header();

$ntronica_news_lead = 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat. Lorem ipsum dolor sit amet, consectetuer adipiscing sit amet, consectetuer. Lorem ipsum dolor sit amet, consectetuer adipiscing sit.';

$ntronica_news_items = array_fill(
	0,
	24,
	array(
		'date'  => '25.01.2023',
		'title' => 'Lorem ipsum dolor',
	)
);
?>

<?php
get_template_part(
	'components/templates-parts/section',
	'page-hero',
	array(
		'title'   => __('News', 'ntronica'),
		'image'   => IMG_PATH . '/news/hero.webp',
		'tagline' => __('We develop innovative equipment to enable the full cycle of microelectronics production and complex r&d activities', 'ntronica'),
		'nav'     => array(
			array(
				'href'  => '#events',
				'label' => __('Events & news', 'ntronica'),
			),
			array(
				'href'  => '#press',
				'label' => __('Press releases', 'ntronica'),
			),
			array(
				'href'  => '#media',
				'label' => __('Media publications', 'ntronica'),
			),
		),
	)
);
?>
<?php
get_template_part(
	'components/templates-parts/section',
	'news-feed',
	array(
		'id'    => 'events',
		'title' => __('Events & news', 'ntronica'),
		'lead'  => $ntronica_news_lead,
		'items' => $ntronica_news_items,
	)
);
?>
<?php
get_template_part(
	'components/templates-parts/section',
	'news-feed',
	array(
		'id'       => 'press',
		'title'    => __('Press releases', 'ntronica'),
		'lead'     => $ntronica_news_lead,
		'modifier' => 'press',
		'items'    => $ntronica_news_items,
	)
);
?>
<?php get_template_part('components/templates-parts/section', 'media-publications'); ?>

<?php
get_footer();
