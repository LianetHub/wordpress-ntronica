<?php
/** Search only content that is displayed publicly by the theme. */

function ntronica_search_field_names()
{
	return array(
		'hero_tagline', 'overview_title', 'overview_intro', 'overview_subtitle', 'overview_features',
		'products_title', 'products_lead',
		'about_hero_title', 'about_hero_tagline', 'about_overview_title', 'about_overview_intro',
		'about_overview_subtitle', 'about_overview_features', 'about_goal_title', 'about_goal_text',
		'about_stats_title', 'about_stats_text_left', 'about_stats_text_right', 'about_stats_items',
		'about_solutions_lead',
		'careers_hero_title', 'careers_hero_tagline', 'careers_team_title', 'careers_team_tagline',
		'careers_team_text', 'careers_vacancies_title',
		'contacts_hero_title', 'contacts_hero_tagline', 'contacts_rep_title', 'contacts_rep_address',
		'tech_hero_title', 'tech_hero_tagline', 'tech_microchips_title', 'tech_microchips_intro_1',
		'tech_microchips_intro_2', 'tech_microchips_intro_3', 'tech_microchips_extra', 'tech_microchips_topics',
		'news_hero_title', 'news_hero_tagline', 'news_events_lead', 'news_press_lead', 'news_media_lead',
		'products_hero_title', 'products_hero_tagline', 'products_intro',
		'product_tagline', 'product_intro', 'product_quick_specs', 'product_key_features', 'product_sections',
		'product_process_text', 'product_process_stages', 'product_micrographs', 'product_spec_rows',
		'vacancy_team', 'vacancy_experience', 'vacancy_education', 'vacancy_excerpt',
		'vacancy_responsibilities', 'vacancy_requirements',
	);
}

/** Use the ACF field schema: never index IDs, image metadata, URLs or arbitrary post meta. */
function ntronica_search_field_text($field, $value)
{
	if (in_array($field['type'] ?? '', array('text', 'textarea', 'wysiwyg'), true)) {
		return is_scalar($value) ? array((string) $value) : array();
	}
	$text = array();
	if ('repeater' === ($field['type'] ?? '') && is_array($value)) {
		foreach ($value as $row) {
			foreach ($field['sub_fields'] ?? array() as $child) {
				$text = array_merge($text, ntronica_search_field_text($child, $row[$child['name']] ?? ''));
			}
		}
	}
	return $text;
}

function ntronica_update_search_index($post_id)
{
	if (is_string($post_id) && 0 === strpos($post_id, 'options')) {
		// Reindex pages displaying shared settings in the current language.
		foreach (get_posts(array('post_type' => 'page', 'post_status' => 'publish', 'numberposts' => -1, 'suppress_filters' => false)) as $page) {
			if (ntronica_search_has_company_info($page->ID) || ntronica_search_has_process_slider($page->ID)) {
				ntronica_update_search_index($page->ID);
			}
		}
		return;
	}
	if (! is_numeric($post_id) || wp_is_post_revision($post_id) || wp_is_post_autosave($post_id)
		|| ! in_array(get_post_type($post_id), array('post', 'page', 'product', 'vacancy'), true)
		|| ! function_exists('get_field_objects')) {
		return;
	}
	$text = array();
	foreach (get_field_objects($post_id) ?: array() as $field) {
		if (in_array($field['name'], ntronica_search_field_names(), true)) {
			$text = array_merge($text, ntronica_search_field_text($field, $field['value']));
		}
	}
	$text = array_merge($text, ntronica_search_catalog_text($post_id));
	$has_company_info = ntronica_search_has_company_info($post_id);
	$has_process_slider = ntronica_search_has_process_slider($post_id);
	if ($has_company_info || $has_process_slider) {
		$original_language = apply_filters('wpml_current_language', null);
		$language = apply_filters('wpml_element_language_code', null, array('element_id' => $post_id, 'element_type' => 'post_' . get_post_type($post_id)));
		if ($language) { do_action('wpml_switch_language', $language); }
		if ($has_company_info) {
			foreach (array('title', 'text', 'email_1', 'email_2', 'phone', 'address', 'cin') as $name) {
				$value = get_field('ntronica_info_' . $name, 'option');
				if (is_string($value)) { $text[] = $value; }
			}
		}
		if ($has_process_slider) {
			$items = get_field('ntronica_slider_items', 'option');
			$items = is_array($items) ? array_filter($items, static function ($item) {
				return is_array($item) && ! empty($item['title']);
			}) : array();
			if ($items) {
				$title = get_field('ntronica_slider_title', 'option');
				if (is_string($title)) { $text[] = $title; }
				$text = array_merge($text, ntronica_search_field_text(acf_get_field('field_ntronica_slider_items'), $items));
			}
		}
		if ($language) { do_action('wpml_switch_language', $original_language); }
	}
	$text = html_entity_decode(wp_strip_all_tags(implode(' ', $text)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
	$text = trim(preg_replace('/\s+/u', ' ', $text));
	update_post_meta($post_id, '_ntronica_public_search', $text);
}

function ntronica_search_has_process_slider($post_id)
{
	if ('page' !== get_post_type($post_id)) { return false; }
	$language = apply_filters('wpml_element_language_code', null, array('element_id' => $post_id, 'element_type' => 'post_page'));
	$front_id = apply_filters('wpml_object_id', (int) get_option('page_on_front'), 'page', true, $language);
	return (int) $post_id === (int) $front_id || 'page-technology.php' === get_page_template_slug($post_id);
}

function ntronica_search_has_company_info($post_id)
{
	if ('page' !== get_post_type($post_id)) { return false; }
	$language = apply_filters('wpml_element_language_code', null, array('element_id' => $post_id, 'element_type' => 'post_page'));
	$front_id = apply_filters('wpml_object_id', (int) get_option('page_on_front'), 'page', true, $language);
	return (int) $post_id === (int) $front_id || 'page-contacts.php' === get_page_template_slug($post_id);
}
add_action('acf/save_post', 'ntronica_update_search_index', 20);
add_action('save_post', 'ntronica_update_search_index', 30);

/**
 * Pages whose public text includes the catalogue: Products, About, and the front page.
 *
 * @param int $post_id Page id.
 * @return bool
 */
function ntronica_page_indexes_catalog($post_id)
{
	if ('page' !== get_post_type($post_id)) {
		return false;
	}

	$template = get_page_template_slug($post_id);
	if (in_array($template, array('page-products.php', 'page-about.php'), true)) {
		return true;
	}

	$language = apply_filters(
		'wpml_element_language_code',
		null,
		array(
			'element_id'   => $post_id,
			'element_type' => 'post_page',
		)
	);
	$front_id = apply_filters('wpml_object_id', (int) get_option('page_on_front'), 'page', true, $language);

	return (int) $post_id === (int) $front_id;
}

/**
 * Catalogue text in the language of this page.
 * Products indexes group copy. About and the front page index group titles only.
 *
 * @param int $post_id Page id.
 * @return array<int, string>
 */
function ntronica_search_catalog_text($post_id)
{
	if (! ntronica_page_indexes_catalog($post_id)) {
		return array();
	}

	$template = get_page_template_slug($post_id);
	$language = apply_filters(
		'wpml_element_language_code',
		null,
		array(
			'element_id'   => $post_id,
			'element_type' => 'post_page',
		)
	);
	$original_language = apply_filters('wpml_current_language', null);
	if ($language) {
		do_action('wpml_switch_language', $language);
	}
	$groups = ntronica_get_catalog_tree();
	if ($language) {
		do_action('wpml_switch_language', $original_language);
	}

	$text = array();
	foreach ($groups as $group) {
		$text[] = $group['title'];
		if ('page-products.php' !== $template) {
			continue;
		}
		if (! empty($group['children'])) {
			foreach ($group['intro'] as $paragraph) {
				$text[] = is_array($paragraph) ? ($paragraph['paragraph'] ?? '') : '';
			}
			foreach ($group['children'] as $child) {
				$text[] = $child['title'];
			}
			continue;
		}
		$text[] = $group['summary'];
	}

	return $text;
}

/**
 * Rebuild the search index of pages that display the catalogue.
 */
function ntronica_reindex_catalog_pages()
{
	$pages = get_posts(
		array(
			'post_type'        => 'page',
			'post_status'      => 'publish',
			'numberposts'      => -1,
			'suppress_filters' => true,
		)
	);
	foreach ($pages as $page) {
		if (! ntronica_page_indexes_catalog($page->ID)) {
			continue;
		}
		ntronica_update_search_index($page->ID);
	}
}
add_action('created_product_category', 'ntronica_reindex_catalog_pages', 30);
add_action('edited_product_category', 'ntronica_reindex_catalog_pages', 30);
add_action('delete_product_category', 'ntronica_reindex_catalog_pages', 30);

/**
 * ACF saves a term as "product_category_{id}" or "term_{id}".
 *
 * @param mixed $context ACF save context.
 */
function ntronica_reindex_catalog_on_term_field_save($context)
{
	if (! is_string($context)) {
		return;
	}

	$term_id = 0;
	if (0 === strpos($context, 'product_category_')) {
		$term_id = (int) substr($context, strlen('product_category_'));
	} elseif (0 === strpos($context, 'term_')) {
		$term_id = (int) substr($context, strlen('term_'));
		$term    = get_term($term_id);
		if (! $term || is_wp_error($term) || 'product_category' !== $term->taxonomy) {
			return;
		}
	}
	if (! $term_id) {
		return;
	}

	ntronica_reindex_catalog_pages();
}
add_action('acf/save_post', 'ntronica_reindex_catalog_on_term_field_save', 30);

add_action('pre_get_posts', function ($query) {
	if (! is_admin() && $query->is_search()) {
		$query->set('post_type', array('post', 'page', 'product', 'vacancy'));
		$query->set('post_status', 'publish');
	}
});

add_filter('posts_search', function ($search, $query) {
	if (is_admin() || ! $query->is_search() || empty($query->query_vars['search_terms'])) {
		return $search;
	}
	global $wpdb;
	$clauses = array();
	$wildcard = $query->get('exact') ? '' : '%';
	$exclude_prefix = apply_filters('wp_query_search_exclusion_prefix', '-');
	foreach ($query->query_vars['search_terms'] as $term) {
		$exclude = $exclude_prefix && 0 === strpos($term, $exclude_prefix);
		if ($exclude) {
			$term = substr($term, strlen($exclude_prefix));
		}
		$like = $wildcard . $wpdb->esc_like($term) . $wildcard;
		$match = $wpdb->prepare(
			"({$wpdb->posts}.post_title LIKE %s OR {$wpdb->posts}.post_excerpt LIKE %s OR {$wpdb->posts}.post_content LIKE %s
			 OR EXISTS (SELECT 1 FROM {$wpdb->postmeta} AS ntronica_search
			 WHERE ntronica_search.post_id = {$wpdb->posts}.ID
			 AND ntronica_search.meta_key = '_ntronica_public_search' AND ntronica_search.meta_value LIKE %s))",
			$like, $like, $like, $like
		);
		$clauses[] = ($exclude ? 'NOT ' : '') . $match;
	}
	$search = ' AND (' . implode(' AND ', $clauses) . ')';
	if (! is_user_logged_in()) {
		$search .= " AND ({$wpdb->posts}.post_password = '')";
	}
	return $search;
}, 10, 2);

function ntronica_search_excerpt($post_id)
{
	$excerpt = get_the_excerpt($post_id);
	if ('' === trim($excerpt)) {
		$excerpt = get_post_meta($post_id, '_ntronica_public_search', true);
	}
	return wp_trim_words($excerpt, 30, '…');
}
