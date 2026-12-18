<?php

/**
 * Single news article.
 *
 * @package ntronica
 */

get_header();

while (have_posts()) {
	the_post();
	get_template_part('components/templates-parts/section', 'news-article');
}

get_footer();
