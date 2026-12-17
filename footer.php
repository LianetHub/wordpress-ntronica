<?php

/**
 * Footer
 *
 * @package ntronica
 */

$ntronica_email_1       = get_field('ntronica_footer_email_1', 'option');
$ntronica_email_2       = get_field('ntronica_footer_email_2', 'option');
$ntronica_phone         = get_field('ntronica_footer_phone', 'option');
$ntronica_website       = get_field('ntronica_footer_website', 'option');
$ntronica_address       = get_field('ntronica_footer_address', 'option');
$ntronica_privacy_url   = get_field('ntronica_footer_privacy_url', 'option');
$ntronica_terms_url     = get_field('ntronica_footer_terms_url', 'option');
$ntronica_footer_ru     = 'ru' === ntronica_current_language();

$ntronica_email_1     = is_string($ntronica_email_1) && '' !== $ntronica_email_1 ? $ntronica_email_1 : '';
$ntronica_email_2     = is_string($ntronica_email_2) && '' !== $ntronica_email_2 ? $ntronica_email_2 : '';
$ntronica_phone       = is_string($ntronica_phone) && '' !== $ntronica_phone ? $ntronica_phone : '';
$ntronica_website     = is_string($ntronica_website) && '' !== $ntronica_website ? $ntronica_website : '';
$ntronica_privacy_url = is_string($ntronica_privacy_url) && '' !== $ntronica_privacy_url ? ntronica_local_page_link($ntronica_privacy_url, 'privacy-policy') : ntronica_page_url('privacy-policy');
$ntronica_terms_url   = is_string($ntronica_terms_url) && '' !== $ntronica_terms_url ? ntronica_local_page_link($ntronica_terms_url, 'terms-of-use') : ntronica_page_url('terms-of-use');
$ntronica_website_url = ntronica_local_page_link($ntronica_website, 'front_page');
if ($ntronica_footer_ru && preg_match('~^https?://(?:www\.)?ntronica\.com/?$~i', $ntronica_website)) {
	$ntronica_website_url = trailingslashit($ntronica_website) . 'ru/';
}

$ntronica_address_lines = array();
if (is_string($ntronica_address) && '' !== $ntronica_address) {
	$ntronica_address_lines = explode("\n", str_replace(array("\r\n", "\r"), "\n", $ntronica_address));
}
?>
</main>
<footer class="footer<?php echo $ntronica_footer_ru ? ' footer--ru' : ''; ?>">
	<div class="container">
		<div class="row footer__grid g-4">
			<div class="col-12 col-xxl-3 footer__copy">
				<div class="row">
					<div class="col-12 col-md-4 col-xxl-12">
						<p class="footer__year"><?php echo esc_html_x('Copyright (c) 2025-2026', 'Footer', 'ntronica'); ?></p>
					</div>
					<div class="col-12 col-md-8 col-xxl-12">
						<?php if ('ru' === ntronica_current_language()) : ?>
							<p class="footer__company">
								<span class="footer__company--desktop-text"><?php echo wp_kses_post(__('Joint Stock Company<br>«Nanotronica»', 'ntronica')); ?></span>
								<span class="footer__company--tablet-text"><?php echo esc_html__('JSC «Nanotronica»', 'ntronica'); ?></span>
								<span class="footer__company--mobile-text"><?php echo esc_html__('Joint Stock Company «Nanotronica»', 'ntronica'); ?></span>
							</p>
						<?php else : ?>
							<p class="footer__company">Nanotronica India
								<span class="footer__company--desktop-text"><?php echo wp_kses_post(__('Private<br>Limited Company', 'ntronica')); ?></span>
								<span class="footer__company--tablet-text"><?php echo esc_html__('Pvt Ltd', 'ntronica'); ?></span>
								<span class="footer__company--mobile-text"><?php echo esc_html__('Private Limited', 'ntronica'); ?></span>
							</p>
						<?php endif; ?>
					</div>
				</div>
			</div>

			<div class="col-12 col-md-4 col-xxl-3">
				<ul class="feature-list">
					<li data-label="<?php echo esc_attr_x('Mail', 'Footer', 'ntronica'); ?>" data-label-short="<?php echo esc_attr_x('Eml', 'Footer', 'ntronica'); ?>">
						<a href="mailto:<?php echo esc_attr($ntronica_email_1); ?>"><?php echo esc_html($ntronica_email_1); ?></a><br>
						<a href="mailto:<?php echo esc_attr($ntronica_email_2); ?>"><?php echo esc_html($ntronica_email_2); ?></a>
					</li>
					<li data-label="<?php echo esc_attr_x('Tel', 'Footer', 'ntronica'); ?>">
						<a href="tel:<?php echo esc_attr(preg_replace('/[^\d+]/', '', $ntronica_phone)); ?>"><?php echo esc_html($ntronica_phone); ?></a>
					</li>
					<li data-label="<?php echo esc_attr_x('Web', 'Footer', 'ntronica'); ?>">
						<a href="<?php echo esc_url($ntronica_website_url); ?>"><?php echo esc_html(preg_replace('#^https?://#', '', $ntronica_website)); ?></a>
					</li>
				</ul>
			</div>

			<div class="col-12 col-md-4 col-xxl-3">
				<?php if (! empty($ntronica_address_lines)) : ?>
					<address class="footer__address" data-label="<?php echo esc_attr_x('Add', 'Footer', 'ntronica'); ?>">
						<?php foreach ($ntronica_address_lines as $ntronica_line) : ?>
							<?php $ntronica_line = trim($ntronica_line); ?>
							<?php if ('' !== $ntronica_line) : ?>
								<span><?php echo esc_html($ntronica_line); ?></span>
							<?php endif; ?>
						<?php endforeach; ?>
					</address>
				<?php endif; ?>
			</div>

			<div class="col-12 col-md-4 col-xxl-3">
				<div class="footer__links">
					<div class="footer__search">
						<?php get_search_form(array('ntronica_variant' => 'footer', 'ntronica_label' => _x('Search', 'Footer', 'ntronica'))); ?>
					</div>
					<div class="footer__policies">
						<a class="footer__link" href="<?php echo esc_url($ntronica_privacy_url); ?>"><?php echo esc_html_x('Privacy policy', 'Footer', 'ntronica'); ?></a>
						<a class="footer__link" href="<?php echo esc_url($ntronica_terms_url); ?>"><?php echo esc_html_x('Terms of use', 'Footer', 'ntronica'); ?></a>
					</div>
				</div>
			</div>
		</div>
	</div>
</footer>
</div><!-- .site-body -->
</div><!-- .wrapper -->
<?php get_template_part('components/templates-parts/cookie-notice'); ?>
<?php wp_footer(); ?>
</body>

</html>
