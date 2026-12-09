<?php

/**
 * Theme setup
 *
 * @package ntronica
 */

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain('ntronica', get_template_directory() . '/languages');

		add_theme_support('title-tag');
		add_theme_support('post-thumbnails');
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		register_nav_menus(
			array(
				'primary' => 'Primary',
			)
		);

		// Product srcset candidates = CSS gallery slot × 2 (see ntronica_product_image_sizes).
		// Main 430→322×2, 768→318×2, 1024→378×2, 1200→408×2, 1440→528×2, 1665→672×2, 2560→945×2.
		add_image_size('ntronica-644', 644, 644, false);
		add_image_size('ntronica-636', 636, 636, false);
		add_image_size('ntronica-756', 756, 756, false);
		add_image_size('ntronica-816', 816, 816, false);
		add_image_size('ntronica-1056', 1056, 1056, false);
		add_image_size('ntronica-1344', 1344, 1344, false);
		add_image_size('ntronica-1890', 1890, 1890, false);
	}
);

/**
 * Cap srcset at ntronica-1890 (945 CSS × 2).
 *
 * sizes already encodes 2× slots. Without this cap, DPR=2 asks for ~3780px
 * and the browser jumps to the full upload.
 *
 * @return int
 */
function ntronica_max_srcset_image_width()
{
	return 1890;
}
add_filter('max_srcset_image_width', 'ntronica_max_srcset_image_width');

/**
 * Target quality for JPEG / WebP derivatives (~≤300KB at 1890).
 *
 * @return int
 */
function ntronica_image_quality()
{
	return 78;
}
add_filter('jpeg_quality', 'ntronica_image_quality');
add_filter('wp_editor_set_quality', 'ntronica_image_quality');

/**
 * Default news categories for the posts page sections.
 */
function ntronica_news_categories()
{
	return array(
		'events' => 'Events & news',
		'press'  => 'Press releases',
		'media'  => 'Media publications',
	);
}

add_action(
	'init',
	function () {
		foreach (ntronica_news_categories() as $ntronica_slug => $ntronica_name) {
			if (! term_exists($ntronica_slug, 'category')) {
				wp_insert_term(
					$ntronica_name,
					'category',
					array(
						'slug' => $ntronica_slug,
					)
				);
			}
		}
	}
);

add_action(
	'pre_get_posts',
	function ($query) {
		if (is_admin() || ! $query->is_main_query() || ! $query->is_home()) {
			return;
		}

		$query->set('posts_per_page', 1);
		$query->set('no_found_rows', true);
	}
);

/**
 * Allow SVG uploads.
 *
 * @param array $mimes Mime types.
 * @return array
 */
function ntronica_allow_svg_uploads($mimes)
{
	$mimes['svg'] = 'image/svg+xml';
	return $mimes;
}
add_filter('upload_mimes', 'ntronica_allow_svg_uploads');

/**
 * Keep SVG type when WordPress finfo check clears it.
 *
 * @param array  $data     Checked file data.
 * @param string $file     Temporary file path.
 * @param string $filename Original filename.
 * @param array  $mimes    Allowed mime types.
 * @return array
 */
function ntronica_fix_svg_filetype($data, $file, $filename, $mimes)
{
	unset($file, $mimes);

	if (! preg_match('/\.svg$/i', $filename)) {
		return $data;
	}

	$data['ext']  = 'svg';
	$data['type'] = 'image/svg+xml';

	return $data;
}
add_filter('wp_check_filetype_and_ext', 'ntronica_fix_svg_filetype', 10, 4);
