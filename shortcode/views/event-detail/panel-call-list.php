	<?php
	$_call_raw  = $ops ? trim( $ops->call_list_url ) : '';
	$_call_urls = array();
	if ( $_call_raw ) {
		$_decoded = json_decode( $_call_raw, true );
		if ( is_array( $_decoded ) ) {
			$_call_urls = array_values( array_filter( array_map( 'trim', $_decoded ) ) );
		} else {
			$_call_urls = array( $_call_raw ); // backward-compat: legacy plain URL
		}
	}
	$_call_max = 3;
	?>
	<div class="hmo-detail-panel hmo-detail-col-side hmo-call-list-card"
		data-event-id="<?php echo (int) $event->eve_id; ?>">
		<div class="hmo-call-list-header">
			<h2 class="hmo-panel-title hmo-panel-title--inline">Call List</h2>
			<button type="button" class="hmo-call-list-add-btn" title="Add a list link"
				<?php echo count( $_call_urls ) >= $_call_max ? 'disabled' : ''; ?>>+</button>
		</div>

		<ul class="hmo-call-list-items">
		<?php foreach ( $_call_urls as $_ci => $_curl ) : ?>
			<li class="hmo-call-list-item" data-index="<?php echo $_ci; ?>">
				<button type="button" class="hmo-call-list-delete"
					title="Delete this list" aria-label="Delete List <?php echo $_ci + 1; ?>">&times;</button>
				<a href="<?php echo esc_url( $_curl ); ?>" target="_blank" rel="noopener"
					class="hmo-call-list-item-label"
					title="Open List <?php echo $_ci + 1; ?>"
					aria-label="Open List <?php echo $_ci + 1; ?>">List <?php echo $_ci + 1; ?> &ndash; click to view &#8599;</a>
			</li>
		<?php endforeach; ?>
		</ul>

		<?php if ( empty( $_call_urls ) ) : ?>
		<p class="hmo-call-list-empty">No lists set &mdash; click <strong>+</strong> to add one.</p>
		<?php endif; ?>

		<!-- New-link form, revealed by the + button -->
		<div class="hmo-call-list-new-form" style="display:none;">
			<input type="url" class="hmo-call-list-url-input hmo-call-list-new-input"
				placeholder="https://docs.google.com/spreadsheets/…">
			<div class="hmo-call-list-edit-actions">
				<button class="hostlinks-btn hostlinks-btn--active hmo-call-list-new-save">Save</button>
				<button class="hostlinks-btn hmo-call-list-new-cancel">Cancel</button>
				<span class="hmo-call-list-save-status hmo-call-list-new-status"></span>
			</div>
		</div>
	</div>
