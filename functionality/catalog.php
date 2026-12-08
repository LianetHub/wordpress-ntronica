<?php

/**
 * Product catalogue from the product_category hierarchy.
 *
 * @package ntronica
 */

/**
 * Term label without HTML entities.
 *
 * @param WP_Term|mixed $term Term.
 * @return string
 */
function ntronica_term_name($term)
{
	if (! $term || is_wp_error($term)) {
		return '';
	}

	return html_entity_decode($term->name, ENT_QUOTES, 'UTF-8');
}

/** Top-level groups with subcategories are sections of Products, not archives. */
function ntronica_catalog_term_is_group($term)
{
	if (! $term || is_wp_error($term) || 'product_category' !== $term->taxonomy || 0 !== (int) $term->parent) {
		return false;
	}

	$children = get_terms(array(
		'taxonomy' => 'product_category',
		'parent' => (int) $term->term_id,
		'hide_empty' => false,
		'fields' => 'ids',
		'number' => 1,
	));
	return ! is_wp_error($children) && ! empty($children);
}

/** Use the same ACF anchor in catalogue sections, menus and breadcrumbs. */
function ntronica_catalog_anchor_id($term)
{
	$anchor = get_field('catalog_anchor', 'product_category_' . $term->term_id);
	return sanitize_title($anchor ?: $term->slug);
}

function ntronica_catalog_term_link($url, $term, $taxonomy)
{
	if ('product_category' === $taxonomy && ntronica_catalog_term_is_group($term)) {
		return ntronica_page_url('products') . '#' . ntronica_catalog_anchor_id($term);
	}
	return $url;
}
add_filter('term_link', 'ntronica_catalog_term_link', 20, 3);

/**
 * Flat category nodes for the current language, loaded once per request.
 *
 * @return array<int, array<string, mixed>>
 */
function ntronica_catalog_nodes()
{
	static $cache = array();

	$language = ntronica_current_language();
	if (isset($cache[$language])) {
		return $cache[$language];
	}

	$terms = get_terms(
		array(
			'taxonomy'   => 'product_category',
			'hide_empty' => false,
		)
	);
	if (is_wp_error($terms) || ! $terms) {
		$cache[$language] = array();
		return $cache[$language];
	}

	$catalog_url = ntronica_page_url('products');
	$nodes       = array();
	foreach ($terms as $term) {
		$nodes[(int) $term->term_id] = ntronica_catalog_node($term, $catalog_url);
	}

	$cache[$language] = $nodes;
	return $nodes;
}

/**
 * One category as a catalogue node. Visibility is the term's own status.
 *
 * @param WP_Term $term        Category.
 * @param string  $catalog_url Products page URL.
 * @return array<string, mixed>
 */
function ntronica_catalog_node($term, $catalog_url)
{
	$context = 'product_category_' . $term->term_id;
	$status  = get_field('catalog_visibility', $context);
	if (! $status) {
		$status = 'active';
	}

	$anchor_id = ntronica_catalog_anchor_id($term);

	$image   = get_field('category_image', $context);
	$intro   = get_field('product_category_intro', $context);
	$summary = get_field('category_summary', $context);
	$order   = get_field('catalog_order', $context);
	$url     = get_term_link($term);
	$active  = 'active' === $status;

	return array(
		'term_id'     => (int) $term->term_id,
		'parent'      => (int) $term->parent,
		'title'       => ntronica_term_name($term),
		'anchor_id'   => $anchor_id,
		'image'       => is_string($image) ? $image : '',
		'summary'     => (string) $summary,
		'intro'       => is_array($intro) ? $intro : array(),
		'order'       => (int) $order,
		'status'      => $status,
		'disabled'    => ! $active,
		'url'         => $active && ! is_wp_error($url) ? $url : '',
		'section_url' => $active ? $catalog_url . '#' . $anchor_id : '',
	);
}

/**
 * Sort siblings by catalogue order, then by term id.
 *
 * @param array<string, mixed> $left  Node.
 * @param array<string, mixed> $right Node.
 * @return int
 */
function ntronica_catalog_compare($left, $right)
{
	if ($left['order'] !== $right['order']) {
		return ($left['order'] < $right['order']) ? -1 : 1;
	}
	if ($left['term_id'] === $right['term_id']) {
		return 0;
	}

	return ($left['term_id'] < $right['term_id']) ? -1 : 1;
}

/**
 * Child nodes of one category. Hidden terms are omitted.
 * A disabled ancestor clears links for the rest of the branch.
 *
 * @param int                  $parent_id           Parent term id. 0 is the catalogue root.
 * @param bool                 $inherited_disabled  Parent branch is not active.
 * @param array<int, bool>     $seen                Ancestors already visited.
 * @return array<int, array<string, mixed>>
 */
function ntronica_catalog_branch($parent_id, $inherited_disabled = false, $seen = array())
{
	$parent_id = (int) $parent_id;
	$branch    = array();

	foreach (ntronica_catalog_nodes() as $term_id => $node) {
		if ((int) $node['parent'] !== $parent_id || 'hidden' === $node['status']) {
			continue;
		}
		if (isset($seen[$term_id])) {
			continue;
		}

		if ($inherited_disabled) {
			$node['disabled']    = true;
			$node['url']         = '';
			$node['section_url'] = '';
		}

		$node['children'] = ntronica_catalog_branch(
			$term_id,
			$node['disabled'],
			$seen + array($term_id => true)
		);
		$branch[] = $node;
	}

	usort($branch, 'ntronica_catalog_compare');
	return $branch;
}

/**
 * Catalogue tree under a parent term. 0 returns the top level.
 *
 * @param int $parent_id Parent term id.
 * @return array<int, array<string, mixed>>
 */
function ntronica_get_catalog_tree($parent_id = 0)
{
	return ntronica_catalog_branch((int) $parent_id);
}

/**
 * Top-level groups for the homepage and About.
 * Card links point at the products page anchor, not the term archive.
 *
 * @return array<int, array<string, mixed>>
 */
function ntronica_get_catalog_groups()
{
	$groups = array();
	foreach (ntronica_get_catalog_tree() as $group) {
		$group['url'] = $group['section_url'];
		$groups[]     = $group;
	}

	return $groups;
}

/**
 * Replace the Products item children with active catalogue anchors.
 *
 * @param array<int, array<string, mixed>> $tree Nav tree.
 * @return array<int, array<string, mixed>>
 */
function ntronica_catalog_nav($tree)
{
	$children = array();
	foreach (ntronica_get_catalog_groups() as $group) {
		if ($group['disabled']) {
			continue;
		}
		$children[] = array(
			'href'  => '#' . $group['anchor_id'],
			'label' => $group['title'],
		);
	}

	$catalog_url = ntronica_page_url('products');
	foreach ($tree as &$item) {
		$slug = isset($item['slug']) ? $item['slug'] : '';
		$url  = isset($item['url']) ? $item['url'] : '';
		if ('products' === $slug || rtrim($url, '/') === rtrim($catalog_url, '/')) {
			$item['children'] = $children;
		}
	}
	unset($item);

	return $tree;
}

/**
 * Term is public when it and every ancestor are active.
 *
 * @param int $term_id Term id.
 * @return bool
 */
function ntronica_catalog_term_is_active($term_id)
{
	$nodes   = ntronica_catalog_nodes();
	$seen    = array();
	$term_id = (int) $term_id;

	while ($term_id) {
		if (isset($seen[$term_id]) || ! isset($nodes[$term_id])) {
			return false;
		}
		$seen[$term_id] = true;
		if ('active' !== $nodes[$term_id]['status']) {
			return false;
		}
		$term_id = (int) $nodes[$term_id]['parent'];
	}

	return true;
}

/**
 * Group archives do not exist. Inactive branches are also unavailable.
 * Keep group terms for the catalogue hierarchy and the product URL structure.
 */
function ntronica_catalog_guard()
{
	$active = true;
	if (is_tax('product_category')) {
		$active = ! ntronica_catalog_term_is_group(get_queried_object())
			&& ntronica_catalog_term_is_active(get_queried_object_id());
	} elseif (is_singular('product')) {
		$term   = ntronica_get_primary_product_category(get_queried_object_id());
		$active = $term && ntronica_catalog_term_is_active($term->term_id);
	}
	if ($active) {
		return;
	}

	global $wp_query;
	$wp_query->set_404();
	status_header(404);
	nocache_headers();
}
add_action('template_redirect', 'ntronica_catalog_guard', 2);

/** Do not advertise unavailable category archives in Rank Math's XML sitemap. */
function ntronica_catalog_sitemap_entry($entry, $type, $object)
{
	if ('term' === $type && isset($object->taxonomy) && 'product_category' === $object->taxonomy) {
		if (ntronica_catalog_term_is_group($object) || ! ntronica_catalog_term_is_active($object->term_id)) {
			return false;
		}
	}
	return $entry;
}
add_filter('rank_math/sitemap/entry', 'ntronica_catalog_sitemap_entry', 10, 3);

/** The same archive policy applies if WordPress's native sitemap is enabled. */
function ntronica_catalog_sitemap_query_args($args, $taxonomy)
{
	if ('product_category' !== $taxonomy) {
		return $args;
	}
	$excluded = isset($args['exclude']) ? (array) $args['exclude'] : array();
	foreach (ntronica_catalog_nodes() as $term_id => $node) {
		if (ntronica_catalog_term_is_group(get_term($term_id, 'product_category')) || ! ntronica_catalog_term_is_active($term_id)) {
			$excluded[] = (int) $term_id;
		}
	}
	$args['exclude'] = array_values(array_unique($excluded));
	return $args;
}
add_filter('wp_sitemaps_taxonomies_query_args', 'ntronica_catalog_sitemap_query_args', 10, 2);

/**
 * Term ids whose own visibility is not active.
 *
 * @return array<int, int>
 */
function ntronica_catalog_excluded_term_ids()
{
	$excluded = array();
	foreach (ntronica_catalog_nodes() as $term_id => $node) {
		if ('active' !== $node['status']) {
			$excluded[] = (int) $term_id;
		}
	}

	return $excluded;
}

/**
 * Drop products from inactive categories out of public queries.
 *
 * @param WP_Query $query Query.
 */
function ntronica_catalog_filter_query($query)
{
	if (is_admin()) {
		return;
	}

	$post_type = (array) $query->get('post_type');
	if (! $query->is_search() && ! in_array('product', $post_type, true)) {
		return;
	}

	$post_status = $query->get('post_status');
	if ($post_status && array('publish') !== (array) $post_status) {
		return;
	}

	$excluded = ntronica_catalog_excluded_term_ids();
	if (! $excluded) {
		return;
	}

	$clause   = array(
		'taxonomy'         => 'product_category',
		'field'            => 'term_id',
		'terms'            => $excluded,
		'operator'         => 'NOT IN',
		'include_children' => true,
	);
	$existing = $query->get('tax_query');
	if ($existing) {
		$query->set('tax_query', array('relation' => 'AND', $existing, $clause));
	} else {
		$query->set('tax_query', array($clause));
	}
}
add_action('pre_get_posts', 'ntronica_catalog_filter_query');
