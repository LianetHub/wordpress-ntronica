<?php

/** Catalogue sections shared by the homepage, About and section navigation. */
function ntronica_get_product_group_image($anchor, $image = '')
{
	if (is_string($image) && '' !== $image) {
		return $image;
	}
	$images = array(
		'thin-films'               => '/home/product-thin-films.webp',
		'wet-process'              => '/home/product-wet-process.webp',
		'process-control'          => '/home/product-process-control.webp',
		'planarization'            => '/home/product-wet-process.webp',
		'metrology'                => '/home/product-process-control.webp',
		'inspection-and-analytics' => '/products/inspection.webp',
	);
	return isset($images[$anchor]) ? IMG_PATH . $images[$anchor] : '';
}

/** @return array<int, array{anchor_id: string, title: string, image: string, url: string}> */
function ntronica_get_product_groups()
{
	$page = get_page_by_path('products');
	if (! $page || ! function_exists('get_field')) {
		return array();
	}
	$language = ntronica_current_language();
	$page_id = apply_filters('wpml_object_id', $page->ID, 'page', false, $language);
	if (! $page_id) {
		return array();
	}
	$url = get_permalink($page_id);
	if (! $url) {
		return array();
	}
	$groups = array();
	if ('ru' !== $language) {
		$groups[] = array(
			'anchor_id'     => 'thin-films',
			'title'         => get_field('products_thin_films_title', $page_id),
			'preview_image' => get_field('products_thin_films_preview_image', $page_id),
		);
	}
	$lines = get_field('products_lines', $page_id);
	$groups = array_merge($groups, is_array($lines) ? $lines : array());
	$cards = array();
	foreach ($groups as $group) {
		$anchor = sanitize_title($group['anchor_id'] ?? '');
		$title = $group['title'] ?? '';
		if ('' === $anchor || ! is_string($title) || '' === trim($title)) {
			continue;
		}
		$cards[] = array(
			'anchor_id' => $anchor,
			'title'     => $title,
			'image'     => ntronica_get_product_group_image($anchor, $group['preview_image'] ?? ''),
			'url'       => $url . '#' . $anchor,
		);
	}
	return $cards;
}

/** Keep catalogue navigation in step with its editable sections in either language. */
function ntronica_product_groups_nav($tree)
{
	$groups = ntronica_get_product_groups();
	$catalogue_url = ntronica_page_url('products');
	foreach ($tree as &$item) {
		if ('products' === ($item['slug'] ?? '') || rtrim($item['url'] ?? '', '/') === rtrim($catalogue_url, '/')) {
			$item['children'] = array_map(function ($group) {
				return array('href' => '#' . $group['anchor_id'], 'label' => $group['title']);
			}, $groups);
		}
	}
	unset($item);
	return $tree;
}
