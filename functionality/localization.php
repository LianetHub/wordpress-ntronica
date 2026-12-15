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
		$id = apply_filters('wpml_object_id', $page->ID, 'page', true, ntronica_current_language());
		return get_permalink($id);
	}
	return home_url('/' . trim($slug, '/') . '/');
}
