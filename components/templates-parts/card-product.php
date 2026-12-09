<?php

/**
 * Product / solution card
 *
 * Canonical markup: media + title (see About → solutions).
 *
 * @package ntronica
 *
 * @var array $args {
 *     @type string $title     Caption.
 *     @type string $url       Permalink.
 *     @type string $image     Image URL.
 *     @type int    $image_id  Optional attachment ID for responsive product images.
 *     @type string $image_alt Optional alt; defaults to title.
 *     @type int    $width     Image width. Default 622.
 *     @type int    $height    Image height. Default 412.
 *     @type string $modifier  Optional BEM modifier (e.g. small).
 *     @type string $description Optional text below the title.
 *     @type bool   $disabled    Render a non-link card. Default false.
 * }
 */

if (! isset($args) || ! is_array($args)) {
	$args = array();
}

$ntronica_card = wp_parse_args(
	$args,
	array(
		'title'     => '',
		'url'       => '',
		'image'     => '',
		'image_id'  => 0,
		'image_alt' => '',
		'width'     => 622,
		'height'    => 412,
		'modifier'  => '',
		'description' => '',
		'disabled' => false,
	)
);

if ('' === $ntronica_card['url'] && ! $ntronica_card['disabled']) {
	return;
}

$ntronica_class = 'product-card';
if ($ntronica_card['disabled']) {
	$ntronica_class .= ' product-card--disabled';
}
if ('' !== $ntronica_card['modifier']) {
	$ntronica_class .= ' product-card--' . sanitize_html_class($ntronica_card['modifier']);
}

$ntronica_image_alt = $ntronica_card['image_alt'];
if ('' === $ntronica_image_alt) {
	$ntronica_image_alt = $ntronica_card['title'];
}

$ntronica_has_image = '' !== $ntronica_card['image'];
?>
<?php if ($ntronica_card['disabled']) : ?>
<div class="<?php echo esc_attr($ntronica_class); ?>" aria-disabled="true">
<?php else : ?>
<a class="<?php echo esc_attr($ntronica_class); ?>" href="<?php echo esc_url($ntronica_card['url']); ?>">
<?php endif; ?>
	<div class="product-card__media" <?php echo $ntronica_has_image ? '' : ' aria-hidden="true"'; ?>>
		<?php if ($ntronica_card['image_id']) : ?>
			<?php echo wp_get_attachment_image((int) $ntronica_card['image_id'], 'full', false, array(
				'class' => 'product-card__img',
				'alt' => $ntronica_image_alt,
				'loading' => 'lazy',
				'sizes' => 'auto, (min-width: 1440px) 25vw, (min-width: 768px) 50vw, 100vw',
			)); ?>
		<?php elseif ($ntronica_has_image) : ?>
			<img
				class="product-card__img"
				src="<?php echo esc_url($ntronica_card['image']); ?>"
				alt="<?php echo esc_attr($ntronica_image_alt); ?>"
				width="<?php echo esc_attr((string) (int) $ntronica_card['width']); ?>"
				height="<?php echo esc_attr((string) (int) $ntronica_card['height']); ?>"
				loading="lazy">
		<?php endif; ?>
	</div>
	<h3 class="product-card__title"><?php echo esc_html($ntronica_card['title']); ?></h3>
	<?php if ('' !== $ntronica_card['description']) : ?>
		<p class="text-lead product-card__description"><?php echo esc_html($ntronica_card['description']); ?></p>
	<?php endif; ?>
<?php if ($ntronica_card['disabled']) : ?>
</div>
<?php else : ?>
</a>
<?php endif; ?>
