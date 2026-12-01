<?php

/**
 * Product custom post type.
 *
 * Category and product routes under the /products/ hub.
 *
 * @package ntronica
 */

/**
 * Register the product post type.
 */
function ntronica_register_product_post_type()
{
	register_post_type(
		'product',
		array(
			'labels'        => array(
				'name'               => 'Products',
				'singular_name'      => 'Product',
				'add_new'            => 'Add new',
				'add_new_item'       => 'Add product',
				'edit_item'          => 'Edit product',
				'new_item'           => 'New product',
				'view_item'          => 'View product',
				'search_items'       => 'Search products',
				'not_found'          => 'No products found',
				'not_found_in_trash' => 'No products found in Trash',
				'menu_name'          => 'Products',
			),
			'public'        => true,
			'has_archive'   => false,
			'show_in_rest'  => false,
			'menu_icon'     => 'dashicons-screenoptions',
			'menu_position' => 7,
			'rewrite'       => array(
				'slug'       => 'products/%product_category%',
				'with_front' => false,
			),
			'supports'      => array('title', 'thumbnail', 'page-attributes'),
		)
	);

	register_taxonomy('product_category', array('product'), array(
		'label'             => 'Product categories',
		'public'            => true,
		'hierarchical'      => true,
		'show_in_quick_edit' => false,
		'show_admin_column' => true,
		'meta_box_cb'       => 'ntronica_product_category_meta_box',
		'rewrite'           => array('slug' => 'products', 'with_front' => false, 'hierarchical' => false),
	));
	add_rewrite_rule('^products/([^/]+)/([^/]+)/?$', 'index.php?product=$matches[2]&product_category=$matches[1]', 'top');
	add_rewrite_rule('^products/([^/]+)/?$', 'index.php?product_category=$matches[1]', 'top');
}
add_action('init', 'ntronica_register_product_post_type');

/**
 * Deepest assigned category. Equal depth keeps the lower term id.
 *
 * @param int $post_id Product id.
 * @return WP_Term|null
 */
function ntronica_get_primary_product_category($post_id)
{
	$terms = wp_get_object_terms($post_id, 'product_category');
	if (is_wp_error($terms) || ! $terms) {
		return null;
	}

	usort($terms, 'ntronica_compare_product_categories');
	return $terms[0];
}

/**
 * Sort categories deepest-first, then by term id.
 *
 * @param WP_Term $left  Category.
 * @param WP_Term $right Category.
 * @return int
 */
function ntronica_compare_product_categories($left, $right)
{
	$left_depth  = count(get_ancestors($left->term_id, 'product_category', 'taxonomy'));
	$right_depth = count(get_ancestors($right->term_id, 'product_category', 'taxonomy'));
	if ($left_depth !== $right_depth) {
		return ($left_depth > $right_depth) ? -1 : 1;
	}
	if ((int) $left->term_id === (int) $right->term_id) {
		return 0;
	}

	return ((int) $left->term_id < (int) $right->term_id) ? -1 : 1;
}

/** A single-select editor avoids ambiguous product URLs. */
function ntronica_product_category_meta_box($post)
{
	$term = ntronica_get_primary_product_category($post->ID);
	$selected = $term ? $term->term_id : 0;
	echo '<input type="hidden" name="tax_input[product_category][]" value="0">';
	wp_dropdown_categories(array(
		'taxonomy' => 'product_category',
		'name' => 'tax_input[product_category][]',
		'selected' => $selected,
		'hide_empty' => false,
		'hierarchical' => true,
		'show_option_none' => 'Select category',
		'option_none_value' => 0,
	));
}

function ntronica_product_permalink($url, $post)
{
	if ('product' !== $post->post_type) {
		return $url;
	}
	$term = ntronica_get_primary_product_category($post->ID);
	$slug = $term ? $term->slug : 'uncategorized';
	return str_replace('%product_category%', $slug, $url);
}
add_filter('post_type_link', 'ntronica_product_permalink', 10, 2);

/** Reject alternate category paths, including additional assigned categories. */
function ntronica_validate_product_category_route()
{
	if (! is_singular('product')) {
		return;
	}
	$post = get_queried_object();
	$term = ntronica_get_primary_product_category($post->ID);
	if (! $term || get_query_var('product_category') !== $term->slug) {
		global $wp_query;
		$wp_query->set_404();
		status_header(404);
		nocache_headers();
	}
}
add_action('template_redirect', 'ntronica_validate_product_category_route', 1);

/**
 * Leave /products/ routes alone. Canonical guessing rewrites category paths.
 *
 * @param string|false $redirect Redirect target.
 * @return string|false
 */
function ntronica_product_canonical_redirect($redirect)
{
	global $wp;
	if (isset($wp->request) && preg_match('#^products/[^/]+#', $wp->request)) {
		return false;
	}

	return $redirect;
}
add_filter('redirect_canonical', 'ntronica_product_canonical_redirect');

/**
 * Flush rewrites once after registering category and nested product routes.
 */
function ntronica_maybe_flush_product_rewrites()
{
	if ('2' === get_option('ntronica_product_rewrite_version')) {
		return;
	}

	flush_rewrite_rules(false);
	update_option('ntronica_product_rewrite_version', '2', false);
}
add_action('init', 'ntronica_maybe_flush_product_rewrites', 99);
