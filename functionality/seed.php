<?php

/**
 * Register the theme UI catalog in WPML String Translation.
 *
 * Idempotent: runs only from WP-CLI or an explicit wpml action, never on
 * regular front-end requests. Existing strings are matched by context/name.
 *
 * @return array{registered:int, translated:int}
 */
function ntronica_seed_wpml_strings()
{
	$result = array('registered' => 0, 'translated' => 0);

	if (! function_exists('icl_register_string') || ! function_exists('icl_t') || ! function_exists('icl_add_string_translation')) {
		return $result;
	}

	foreach (ntronica_ui_translations() as $source => $translation) {
		$string_id = icl_register_string('ntronica', md5($source), $source, false, 'en');

		if (! $string_id) {
			continue;
		}

		$result['registered']++;

		if ('' !== $translation) {
			icl_add_string_translation($string_id, 'ru', $translation, ICL_TM_COMPLETE);
			$result['translated']++;
		}
	}

	return $result;
}

// CLI-only entry point: wp eval 'ntronica_seed_wpml_strings();'
if (defined('WP_CLI') && WP_CLI) {
	WP_CLI::add_command('ntronica seed-wpml-strings', function () {
		$result = ntronica_seed_wpml_strings();
		WP_CLI::success(sprintf('WPML strings registered: %d, translated: %d', $result['registered'], $result['translated']));
	});
}

// Optional admin action for one-shot seeding: ?ntronica_seed_wpml_strings=1
add_action('admin_init', function () {
	if (! isset($_GET['ntronica_seed_wpml_strings']) || ! current_user_can('manage_options')) {
		return;
	}

	$result = ntronica_seed_wpml_strings();
	wp_die(
		esc_html(sprintf('WPML strings registered: %d, translated: %d', $result['registered'], $result['translated'])),
		esc_html('WPML seed'),
		array('response' => 200)
	);
});
