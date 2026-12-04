<?php

$ntronica_table = $args['table'] ?? array();
$ntronica_table_rows = $ntronica_table['rows'] ?? array();
if (! is_array($ntronica_table_rows) || ! $ntronica_table_rows) {
	return;
}
$ntronica_headers = preg_split('/\R/u', trim((string) ($ntronica_table['columns'] ?? '')));
$ntronica_column_count = max(1, count($ntronica_headers));
$ntronica_layer_table = 'layers' === ($ntronica_table['appearance'] ?? 'plain');
?>
<?php if ($ntronica_layer_table) : ?><div class="product-content__panel"><?php endif; ?>
	<div class="product-content__table-wrap<?php echo $ntronica_layer_table ? ' product-content__table-wrap--layers' : ''; ?>">
		<table class="product-content__table text-block">
			<?php if (! empty($ntronica_table['caption'])) : ?><caption class="subtitle"><?php echo esc_html($ntronica_table['caption']); ?></caption><?php endif; ?>
			<?php if (empty($ntronica_table['hide_header'])) : ?><thead>
					<tr><?php foreach ($ntronica_headers as $ntronica_header) : ?><th scope="col"><?php echo esc_html($ntronica_header); ?></th><?php endforeach; ?></tr>
				</thead><?php endif; ?>
			<tbody>
				<?php foreach ($ntronica_table_rows as $ntronica_row) : ?>
					<?php $ntronica_values = preg_split('/\R/u', trim((string) ($ntronica_row['values'] ?? ''))); ?>
					<tr>
						<th scope="row"><?php echo esc_html($ntronica_row['label'] ?? ''); ?></th>
						<?php for ($ntronica_i = 0; $ntronica_i < $ntronica_column_count - 1; $ntronica_i++) : ?><td><?php echo esc_html($ntronica_values[$ntronica_i] ?? ''); ?></td><?php endfor; ?>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php if ($ntronica_layer_table) : ?>
	</div><?php endif; ?>