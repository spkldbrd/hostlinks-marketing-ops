<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$layout    = HMO_Event_Detail_Layout::get();
$back_link = HMO_Event_Detail_Layout::back_link();
$panels    = array(
	'checklist' => 'Checklist',
	'call_list' => 'Call list',
	'notes'     => 'Notes',
	'tools'     => 'Tools',
	'insights'  => 'Insights',
	'activity'  => 'Recent activity',
	'stage_bar' => 'Current stage in the blue bar',
);
$columns   = array(
	'notes'    => 'Notes',
	'tools'    => 'Tools',
	'insights' => 'Insights',
);
?>
<form method="post" action="">
	<?php wp_nonce_field( 'hmo_save_event_detail_layout' ); ?>

	<p>These settings apply to every Event Detail page. Turning a panel off hides it. Column choices move Notes, Tools, and Insights between the left and right columns. Checklist stays in the left column. Recent activity stays full width under both columns.</p>

	<h2>Show on the page</h2>
	<table class="form-table" role="presentation">
		<?php foreach ( $panels as $key => $label ) : ?>
		<tr>
			<th scope="row"><?php echo esc_html( $label ); ?></th>
			<td>
				<label>
					<input type="checkbox" name="hmo_ed_<?php echo esc_attr( $key ); ?>" value="1" <?php checked( 1, (int) $layout[ $key ] ); ?>>
					Show
				</label>
			</td>
		</tr>
		<?php endforeach; ?>
	</table>

	<h2>Column</h2>
	<p class="description">Call list always sits immediately to the left of Tools, in the Tools column. If Call list is off, Tools uses the full width of that column. If Tools is off and Call list is on, Call list uses the full width of the Tools column.</p>
	<table class="form-table" role="presentation">
		<?php foreach ( $columns as $key => $label ) : ?>
		<tr>
			<th scope="row"><label for="hmo_ed_<?php echo esc_attr( $key ); ?>_column"><?php echo esc_html( $label ); ?></label></th>
			<td>
				<select id="hmo_ed_<?php echo esc_attr( $key ); ?>_column" name="hmo_ed_<?php echo esc_attr( $key ); ?>_column">
					<option value="left" <?php selected( $layout[ $key . '_column' ], 'left' ); ?>>Left column</option>
					<option value="right" <?php selected( $layout[ $key . '_column' ], 'right' ); ?>>Right column</option>
				</select>
			</td>
		</tr>
		<?php endforeach; ?>
	</table>

	<h2>Header link</h2>
	<p class="description">The link at the top right, above the blue bar. Clear the URL and save to hide it.</p>
	<table class="form-table" role="presentation">
		<tr>
			<th scope="row"><label for="hmo_ed_back_label">Link text</label></th>
			<td>
				<input type="text" class="regular-text" id="hmo_ed_back_label" name="hmo_ed_back_label" value="<?php echo esc_attr( $layout['back_label'] ); ?>">
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="hmo_ed_back_url">Link URL</label></th>
			<td>
				<input type="url" class="large-text" id="hmo_ed_back_url" name="hmo_ed_back_url" value="<?php echo esc_attr( $back_link['url'] ); ?>" placeholder="https://">
			</td>
		</tr>
	</table>

	<?php submit_button( 'Save Event Page', 'primary', 'hmo_save_event_detail_layout' ); ?>
</form>
