<?php

/** Separate Rank Math indexes for the default site and the WPML /ru/ directory. */
function ntronica_sitemap_enabled()
{
	return defined('ICL_SITEPRESS_VERSION') && class_exists('RankMath\Helper')
		&& RankMath\Helper::is_module_active('sitemap');
}

/**
 * WPML SEO attaches alternate URLs on parse_request and rejects directory
 * sitemaps on parse_query. Give Rank Math its original route just before its
 * router runs at priority 1, keeping the language and page number intact.
 */
function ntronica_route_sitemap($wp)
{
	$type = $wp->query_vars['sitemap'] ?? '';
	if (! is_string($type) || '' === $type || ! ntronica_sitemap_enabled()) {
		return;
	}

	unset($wp->query_vars['sitemap']);
	add_action('parse_query', static function ($query) use ($type) {
		if (! $query->is_main_query()) {
			return;
		}
		$query->set('sitemap', $type);
		// Rank Math's XML cache key is shared between the two languages.
		add_filter('rank_math/sitemap/enable_caching', '__return_false', PHP_INT_MAX);
		add_filter('rank_math/sitemap/post_count/where', 'ntronica_sitemap_posts_where', 10, 2);
		add_filter('rank_math/sitemap/get_posts/where', 'ntronica_sitemap_posts_where', 10, 2);
		add_filter('terms_clauses', 'ntronica_sitemap_terms_clauses', 10, 2);
		add_filter('rank_math/sitemap/index/entry', 'ntronica_sitemap_index_entry', 99);
		add_filter('rank_math/sitemap/url', 'ntronica_sitemap_url', PHP_INT_MAX, 2);
	}, 0);
}
add_action('parse_request', 'ntronica_route_sitemap', 0);

/** Apply the same restriction before both counting and paginating posts. */
function ntronica_sitemap_posts_where($where, $type)
{
	global $wpdb;
	if (! apply_filters('wpml_is_translated_post_type', false, $type)) {
		return $where;
	}

	return $where . $wpdb->prepare(
		" AND EXISTS (SELECT 1 FROM {$wpdb->prefix}icl_translations tr
			WHERE tr.element_id = p.ID AND tr.element_type = %s AND tr.language_code = %s)",
		'post_' . $type,
		ntronica_current_language()
	);
}

/** Rank Math removes WPML's term filters while building XML. */
function ntronica_sitemap_terms_clauses($clauses, $taxonomies)
{
	global $wpdb;
	if (1 !== count($taxonomies)) {
		return $clauses;
	}
	$taxonomy = reset($taxonomies);
	if (apply_filters('wpml_is_translated_taxonomy', false, $taxonomy)) {
		$condition = $wpdb->prepare(
			"EXISTS (SELECT 1 FROM {$wpdb->prefix}icl_translations tr
				WHERE tr.element_id = tt.term_taxonomy_id AND tr.element_type = %s AND tr.language_code = %s)",
			'tax_' . $taxonomy,
			ntronica_current_language()
		);
		$clauses['where'] = empty($clauses['where']) ? $condition : '(' . $clauses['where'] . ') AND ' . $condition;
	}
	return $clauses;
}

/** Use the language directory even if Rank Math supplied a root-level link. */
function ntronica_sitemap_index_entry($entry)
{
	if (! empty($entry['loc'])) {
		$entry['loc'] = trailingslashit(home_url('/')) . wp_basename($entry['loc']);
		// Rank Math calculates this timestamp across all languages.
		unset($entry['lastmod']);
	}
	return $entry;
}

/** Also covers archive and home URLs that bypass the sitemap/entry filter. */
function ntronica_sitemap_url($xml, $entry)
{
	if (empty($entry['loc']) || ntronica_url_language($entry['loc']) !== ntronica_current_language()) {
		return '';
	}
	return $xml;
}

/** A host has one robots.txt. Preserve unrelated directives and private sites. */
function ntronica_language_robots($output, $public)
{
	if (! ntronica_sitemap_enabled()) {
		return $output;
	}

	$root = ntronica_site_root();
	// On staging only split an index that the site already advertises.
	if (! $public && ! preg_match('~^Sitemap:\h*' . preg_quote($root, '~') . '(?:ru/)?sitemap_index\.xml\s*$~mi', $output)) {
		return $output;
	}
	foreach (array('sitemap_index.xml', 'ru/sitemap_index.xml') as $path) {
		$url = $root . $path;
		if (! preg_match('~^Sitemap:\h*' . preg_quote($url, '~') . '\s*$~mi', $output)) {
			$output = rtrim($output) . "\nSitemap: " . $url . "\n";
		}
	}
	return $output;
}
add_filter('robots_txt', 'ntronica_language_robots', PHP_INT_MAX, 2);
