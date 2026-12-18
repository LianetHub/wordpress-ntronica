<?php

/** Each section has its own publication threshold in each language. */
const NTRONICA_NEWS_MINIMUMS = array(
	'events' => 4,
	'press'  => 4,
	'media'  => 3,
);

function ntronica_news_page_id($language = null)
{
	$id = (int) get_option('page_for_posts');
	return $id ? (int) apply_filters('wpml_object_id', $id, 'page', false, $language ?? ntronica_current_language()) : 0;
}

function ntronica_news_category_id($field, $page_id, $language = null)
{
	$id = $page_id ? (int) get_field($field, $page_id) : 0;
	return $id ? (int) apply_filters('wpml_object_id', $id, 'category', false, $language ?? ntronica_current_language()) : 0;
}

/** Keep the eligibility check and the actual card queries in sync, including child categories. */
function ntronica_news_query($category, $limit, $count_only = false)
{
	if ($category < 1) {
		return null;
	}

	return new WP_Query(array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'has_password'        => false,
		'cat'                 => $category,
		'ignore_sticky_posts' => true,
		'posts_per_page'      => $limit,
		'fields'              => $count_only ? 'ids' : 'all',
		'no_found_rows'       => ! $count_only || ! is_admin(),
	));
}

/** Cache only for this request. Never substitute the other language for a missing translation. */
function ntronica_news_status($language = null)
{
	static $cache = array();
	$language = $language ?? ntronica_current_language();
	if (isset($cache[$language])) {
		return $cache[$language];
	}

	$original = apply_filters('wpml_current_language', null);
	$switch   = $original && $language !== $original;
	if ($switch) {
		do_action('wpml_switch_language', $language);
	}
	try {
		$page_id = ntronica_news_page_id($language);
		$published = $page_id && 'publish' === get_post_status($page_id);
		$categories = $counts = $visible = array();
		foreach (NTRONICA_NEWS_MINIMUMS as $key => $minimum) {
			$categories[$key] = ntronica_news_category_id("news_{$key}_category", $page_id, $language);
			// Visitors only need to reach the threshold. Editors see the full count.
			$query = ntronica_news_query($categories[$key], $minimum, true);
			$counts[$key] = $query ? (int) (is_admin() ? $query->found_posts : $query->post_count) : 0;
			$visible[$key] = $published && $counts[$key] >= $minimum;
		}
		$menu_visible = ! in_array(false, $visible, true);
		return $cache[$language] = compact('page_id', 'categories', 'counts', 'visible', 'menu_visible');
	} finally {
		if ($switch) {
			do_action('wpml_switch_language', $original);
		}
	}
}

/** Technology has its own ACF selector and may use a different media category. */
function ntronica_technology_media_category()
{
	static $cache = array();
	$language = ntronica_current_language();
	if (isset($cache[$language])) {
		return $cache[$language];
	}
	if (is_page_template('page-technology.php') || is_page('technology')) {
		$page_id = get_queried_object_id();
	} else {
		$page = get_page_by_path('technology');
		$page_id = $page ? (int) apply_filters('wpml_object_id', $page->ID, 'page', false, $language) : 0;
	}
	$category = ntronica_news_category_id('tech_media_category', $page_id, $language);
	$minimum = NTRONICA_NEWS_MINIMUMS['media'];
	$query = ntronica_news_query($category, $minimum, true);
	return $cache[$language] = $query && $query->post_count >= $minimum ? $category : 0;
}

/** Remove links to hidden sections from both ACF and built-in navigation. */
function ntronica_news_section_links($links, $page)
{
	if (! is_array($links) || ! $links) {
		return $links;
	}
	return array_values(array_filter($links, static function ($link) use ($page) {
		$key = wp_parse_url($link['href'] ?? '', PHP_URL_FRAGMENT);
		if ('technology' === $page && 'media' === $key) {
			return (bool) ntronica_technology_media_category();
		}
		if ('news' === $key) {
			$key = 'events';
		}
		return ! isset(NTRONICA_NEWS_MINIMUMS[$key]) || ntronica_news_status()['visible'][$key];
	}));
}

/** Every cached page contains the sidebar. Purge once after the post and its terms are saved. */
function ntronica_news_schedule_purge()
{
	if (function_exists('wpfc_clear_all_cache') && ! has_action('shutdown', 'ntronica_news_purge_pages')) {
		add_action('shutdown', 'ntronica_news_purge_pages');
	}
}

function ntronica_news_purge_pages()
{
	wpfc_clear_all_cache(false);
}

function ntronica_is_news_page_id($id)
{
	return $id && in_array((int) $id, array(ntronica_news_page_id('ru'), ntronica_news_page_id('en')), true);
}

add_action('transition_post_status', static function ($new, $old, $post) {
	if ('publish' !== $new && 'publish' !== $old) {
		return;
	}
	$section_page = 'page' === $post->post_type
		&& (ntronica_is_news_page_id($post->ID) || 'page-technology.php' === get_page_template_slug($post->ID));
	if ('post' === $post->post_type || $section_page) {
		ntronica_news_schedule_purge();
	}
}, 10, 3);

function ntronica_news_terms_changed($id, $terms, $taxonomy)
{
	if ('category' === $taxonomy && 'post' === get_post_type($id) && 'publish' === get_post_status($id)) {
		ntronica_news_schedule_purge();
	}
}
add_action('added_term_relationship', 'ntronica_news_terms_changed', 10, 3);
add_action('deleted_term_relationships', 'ntronica_news_terms_changed', 10, 3);
add_action('edited_category', 'ntronica_news_schedule_purge');
add_action('delete_category', 'ntronica_news_schedule_purge');
add_action('update_option_page_for_posts', 'ntronica_news_schedule_purge');

/** Use the edited translation, or the WPML language filter on list screens. */
function ntronica_news_admin_language($post = null)
{
	$language = apply_filters('wpml_current_language', null);
	if ($post instanceof WP_Post) {
		$translation = apply_filters('wpml_element_language_code', null, array(
			'element_id'   => $post->ID,
			'element_type' => 'post_' . $post->post_type,
		));
		$language = $translation ?: $language;
	}
	return in_array($language, array('en', 'ru', 'all'), true) ? $language : ntronica_current_language();
}

/** In the combined view, use the editor's WordPress interface language. */
function ntronica_news_admin_russian($language)
{
	return 'ru' === $language || ('all' === $language && 'ru' === substr(get_user_locale(), 0, 2));
}

add_action('admin_enqueue_scripts', static function () {
	$screen = get_current_screen();
	if ($screen && in_array($screen->id, array('edit-post', 'edit-category', 'post', 'page'), true)) {
		wp_enqueue_style(
			'ntronica-news-admin',
			STYLES_PATH . '/news-admin.min.css',
			array(),
			ntronica_asset_ver(STYLES_DIR . '/news-admin.min.css')
		);
	}
});

function ntronica_news_admin_notice($post = null)
{
	$selected = ntronica_news_admin_language($post);
	$ru = ntronica_news_admin_russian($selected);
	$languages = 'all' === $selected ? array('ru', 'en') : array($selected);
	$labels = $ru
		? array('events' => 'Новости', 'press' => 'Пресс-релизы', 'media' => 'СМИ о нас')
		: array('events' => 'Events & news', 'press' => 'Press releases', 'media' => 'Media publications');
	$rows = array();
	$warning = false;
	foreach ($languages as $language) {
		$rows[$language] = ntronica_news_status($language);
		$warning = $warning || ! $rows[$language]['menu_visible'];
	}
	?>
	<details class="ntronica-news-status<?php echo $warning ? ' is-warning' : ''; ?>" lang="<?php echo $ru ? 'ru' : 'en'; ?>"<?php echo $warning ? ' open' : ''; ?>>
		<summary class="ntronica-news-status__summary">
			<svg class="ntronica-news-status__icon" width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true" focusable="false">
				<circle cx="10" cy="10" r="8.5" stroke="currentColor" stroke-width="1.6"/>
				<path d="M10 5.5v5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
				<circle cx="10" cy="14" r="1.15" fill="currentColor"/>
			</svg>
			<span class="ntronica-news-status__rows">
				<?php foreach ($rows as $language => $status) : ?>
					<span class="ntronica-news-status__row">
						<span><strong><?php echo esc_html(strtoupper($language)); ?></strong></span>
						<span>
							<?php echo $ru ? '«Новости» в меню' : 'News in the menu'; ?>
							<?php if ($status['menu_visible']) : ?>
								<strong class="ntronica-news-status__visible"><?php echo $ru ? 'Видны' : 'Visible'; ?></strong>
							<?php else : ?>
								<strong class="ntronica-news-status__hidden"><?php echo $ru ? 'Скрыты' : 'Hidden'; ?></strong>
							<?php endif; ?>
						</span>
						<?php foreach (NTRONICA_NEWS_MINIMUMS as $key => $minimum) : ?>
							<span>
								<?php echo esc_html($labels[$key]); ?>
								<strong<?php echo $status['counts'][$key] < $minimum ? ' class="ntronica-news-status__shortfall"' : ''; ?>><?php printf('%d/%d', $status['counts'][$key], $minimum); ?></strong>
								<?php if (! $status['visible'][$key]) : ?>
									<strong class="ntronica-news-status__hidden"><?php echo $ru ? 'Секция скрыта' : 'Section hidden'; ?></strong>
								<?php endif; ?>
							</span>
						<?php endforeach; ?>
					</span>
				<?php endforeach; ?>
			</span>
			<span class="ntronica-news-status__toggle">
				<?php echo $ru ? 'Подробнее' : 'Details'; ?>
				<svg width="12" height="8" viewBox="0 0 12 8" fill="none" aria-hidden="true" focusable="false">
					<path d="m1 1.5 5 5 5-5" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
				</svg>
			</span>
		</summary>
		<div class="ntronica-news-status__help">
			<?php foreach ($rows as $language => $status) : ?>
				<?php if ($status['menu_visible']) {
					continue;
				} ?>
				<?php if (! $status['page_id'] || 'publish' !== get_post_status($status['page_id'])) : ?>
					<p><strong><?php echo esc_html(strtoupper($language)); ?></strong> <?php echo $ru ? 'Страница записей не назначена или не опубликована.' : 'The posts page is missing or unpublished.'; ?></p>
				<?php else : ?>
					<?php foreach ($status['categories'] as $key => $category) : ?>
						<?php $missing = NTRONICA_NEWS_MINIMUMS[$key] - $status['counts'][$key]; ?>
						<?php if (! $category) : ?>
							<p><strong><?php echo esc_html(strtoupper($language) . ' ' . $labels[$key]); ?></strong> <?php echo $ru ? 'Рубрика не выбрана или не переведена.' : 'Category not selected or not translated.'; ?></p>
						<?php elseif ($missing > 0) : ?>
							<p>
								<strong><?php echo esc_html(strtoupper($language) . ' ' . $labels[$key]); ?></strong>
								<?php
								if ($ru) {
									printf('Опубликуйте ещё %d %s.', $missing, 1 === $missing ? 'запись' : 'записи');
								} else {
									printf('Publish %d more %s.', $missing, 1 === $missing ? 'post' : 'posts');
								}
								?>
							</p>
						<?php endif; ?>
					<?php endforeach; ?>
				<?php endif; ?>
			<?php endforeach; ?>
			<?php if ($ru) : ?>
				<p>Первое число показывает, сколько записей опубликовано без пароля. Второе указывает минимум для показа секции.</p>
				<p>Если хотя бы в одной рубрике не хватает записей, «Новости» и все подпункты исчезают из меню на этом языке. По прямой ссылке остаются доступны секции, набравшие минимум. Блок «СМИ о нас» на странице «Технологии» проверяется отдельно.</p>
			<?php else : ?>
				<p>The first number counts published posts without a password. The second is the minimum needed to show the section.</p>
				<p>If any category falls below its minimum, News and its submenu disappear for that language. Visitors can still open the page directly to see sections that meet their minimums. The Technology page checks its media publications separately.</p>
			<?php endif; ?>
		</div>
	</details>
	<?php
}

// WordPress renders the bulk toolbar inside the posts form, after WPML's language links.
add_action('admin_footer-edit.php', static function () {
	$screen = get_current_screen();
	if (! $screen || 'edit-post' !== $screen->id) {
		return;
	}
	?>
	<script>
		(() => {
			const panel = document.querySelector('details.ntronica-news-status');
			const toolbar = document.querySelector('#posts-filter .tablenav.top');
			if (panel && toolbar) toolbar.before(panel);
		})();
	</script>
	<?php
});

add_action('admin_notices', static function () {
	$screen = get_current_screen();
	if ($screen && ('edit-post' === $screen->id || 'edit-category' === $screen->id)) {
		ntronica_news_admin_notice();
	}
});

// A meta box remains visible in both the classic editor and the block editor.
add_action('add_meta_boxes', static function ($type, $post) {
	if ('post' === $type || ('page' === $type && ntronica_is_news_page_id($post->ID))) {
		$title = ntronica_news_admin_russian(ntronica_news_admin_language($post)) ? 'Видимость новостных секций' : 'News section visibility';
		add_meta_box('ntronica-news-status', $title, 'ntronica_news_admin_notice', $type, 'normal', 'high');
	}
}, 10, 2);
