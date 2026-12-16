<?php

/** Language helpers shared by templates and frontend controls. */
function ntronica_current_language()
{
	$language = apply_filters('wpml_current_language', null);
	if (! is_string($language) || '' === $language) {
		$language = substr(get_locale(), 0, 2);
	}
	return 'ru' === $language ? 'ru' : 'en';
}

add_filter('body_class', function ($classes) {
	$classes[] = 'lang-' . ntronica_current_language();
	return $classes;
});

// Keep WPML translation relationships without advertising alternate pages.
add_filter('wpml_head_langs', '__return_empty_array', PHP_INT_MAX);
add_filter('wpml_hreflangs_html', '__return_empty_string', PHP_INT_MAX);

/** WPML filters home_url() to include the active language directory. */
function ntronica_site_root()
{
	return preg_replace('#/ru/$#', '/', home_url('/'));
}

/** Classify page paths only. External sites and shared files have no language. */
function ntronica_url_language($url)
{
	if (! is_string($url) || '' === $url) {
		return null;
	}
	$parts = wp_parse_url($url);
	if (! is_array($parts)) {
		return null;
	}
	if (isset($parts['host']) && 0 !== strcasecmp($parts['host'], wp_parse_url(home_url('/'), PHP_URL_HOST))) {
		return null;
	}
	$path = $parts['path'] ?? (isset($parts['host']) ? '/' : '');
	if (0 !== strpos($path, '/') || preg_match('#^/(wp-content|wp-includes|wp-admin|wp-json)/#', $path)) {
		return null;
	}
	return preg_match('#^/ru(/|$)#', $path) ? 'ru' : 'en';
}

/** A copied canonical or WordPress URL guess must not point at the other site. */
function ntronica_same_language_canonical($url)
{
	$language = ntronica_url_language($url);
	return null === $language || $language === ntronica_current_language() ? $url : false;
}
add_filter('rank_math/frontend/canonical', 'ntronica_same_language_canonical', 99);
add_filter('redirect_canonical', 'ntronica_same_language_canonical', 99);

/** Resolve copied links against the current language, keeping section anchors. */
function ntronica_local_page_link($url, $slug = '')
{
	$language = ntronica_url_language($url);
	if (null === $language || $language === ntronica_current_language()) {
		return $url;
	}

	$path = wp_parse_url($url, PHP_URL_PATH) ?: '/';
	if ('front_page' === $slug || ('' === $slug && in_array($path, array('/', '/ru', '/ru/'), true))) {
		$target = home_url('/');
	} elseif ('' !== $slug) {
		$target = ntronica_page_url($slug);
	} else {
		$target = apply_filters('wpml_permalink', ntronica_site_root() . ltrim($path, '/'), ntronica_current_language(), true);
	}
	if (! $target || ntronica_url_language($target) !== ntronica_current_language()) {
		return '';
	}
	return $target . strpbrk($url, '?#');
}

/** Protect links pasted into the editor and CF7 without changing stored content. */
function ntronica_local_content_links($html)
{
	if (is_admin() || ! is_string($html) || false === stripos($html, '<a') || ! class_exists('WP_HTML_Tag_Processor')) {
		return $html;
	}
	$tags = new WP_HTML_Tag_Processor($html);
	while ($tags->next_tag('a')) {
		$href = $tags->get_attribute('href');
		if (! is_string($href) || '' === $href) {
			continue;
		}
		$local = ntronica_local_page_link($href);
		if ('' === $local) {
			$tags->remove_attribute('href');
		} elseif ($local !== $href) {
			$tags->set_attribute('href', $local);
		}
	}
	return $tags->get_updated_html();
}
add_filter('the_content', 'ntronica_local_content_links', 99);
add_filter('acf_the_content', 'ntronica_local_content_links', 99);
add_filter('wpcf7_form_elements', 'ntronica_local_content_links', 99);

/** Translate JavaScript labels through the theme text domain. */
function ntronica_frontend_translations()
{
	$labels = array(
		'form' => array(
			'nameError' => __('Enter your name', 'ntronica'),
			'emailError' => __('Enter a valid e-mail', 'ntronica'),
			'phoneError' => __('Enter a valid phone number', 'ntronica'),
			'addFile' => __('ADD FILE', 'ntronica'),
			'replaceFile' => __('REPLACE FILE', 'ntronica'),
			'removeFile' => __('Remove item', 'ntronica'),
			'sending' => __('SENDING...', 'ntronica'),
		),
		'swiper' => array(
			'prevSlideMessage' => __('Previous slide', 'ntronica'),
			'nextSlideMessage' => __('Next slide', 'ntronica'),
			'firstSlideMessage' => __('This is the first slide', 'ntronica'),
			'lastSlideMessage' => __('This is the last slide', 'ntronica'),
			'paginationBulletMessage' => __('Go to slide {{index}}', 'ntronica'),
		),
		'fancybox' => array(
			'PANUP' => __('Move up', 'ntronica'),
			'PANDOWN' => __('Move down', 'ntronica'),
			'PANLEFT' => __('Move left', 'ntronica'),
			'PANRIGHT' => __('Move right', 'ntronica'),
			'ZOOMIN' => __('Zoom in', 'ntronica'),
			'ZOOMOUT' => __('Zoom out', 'ntronica'),
			'TOGGLEZOOM' => __('Toggle zoom level', 'ntronica'),
			'TOGGLE1TO1' => __('Toggle zoom level', 'ntronica'),
			'ITERATEZOOM' => __('Toggle zoom level', 'ntronica'),
			'ROTATECCW' => __('Rotate counterclockwise', 'ntronica'),
			'ROTATECW' => __('Rotate clockwise', 'ntronica'),
			'FLIPX' => __('Flip horizontally', 'ntronica'),
			'FLIPY' => __('Flip vertically', 'ntronica'),
			'FITX' => __('Fit horizontally', 'ntronica'),
			'FITY' => __('Fit vertically', 'ntronica'),
			'RESET' => __('Reset', 'ntronica'),
			'TOGGLEFS' => __('Toggle fullscreen', 'ntronica'),
			'GOTO' => __('Go to slide #%d', 'ntronica'),
			'CLOSE' => __('Close', 'ntronica'),
			'NEXT' => __('Next', 'ntronica'),
			'PREV' => __('Previous', 'ntronica'),
			'MODAL' => __('You can close this modal content with the ESC key', 'ntronica'),
			'ERROR' => __('Something Went Wrong, Please Try Again Later', 'ntronica'),
			'IMAGE_ERROR' => __('Image Not Found', 'ntronica'),
			'ELEMENT_NOT_FOUND' => __('HTML Element Not Found', 'ntronica'),
			'AJAX_NOT_FOUND' => __('Error Loading AJAX : Not Found', 'ntronica'),
			'AJAX_FORBIDDEN' => __('Error Loading AJAX : Forbidden', 'ntronica'),
			'IFRAME_ERROR' => __('Error Loading Page', 'ntronica'),
			'TOGGLE_ZOOM' => __('Toggle zoom level', 'ntronica'),
			'TOGGLE_THUMBS' => __('Toggle thumbnails', 'ntronica'),
			'TOGGLE_SLIDESHOW' => __('Toggle slideshow', 'ntronica'),
			'TOGGLE_FULLSCREEN' => __('Toggle full-screen mode', 'ntronica'),
			'DOWNLOAD' => __('Download', 'ntronica'),
		),
	);
	return $labels;
}

/** Resolve the translated page rather than appending an English slug to /ru/. */
function ntronica_page_url($slug)
{
	$page = get_page_by_path($slug);
	if ($page) {
		$id = apply_filters('wpml_object_id', $page->ID, 'page', false, ntronica_current_language());
		return $id ? get_permalink($id) : home_url('/');
	}
	return home_url('/' . trim($slug, '/') . '/');
}
