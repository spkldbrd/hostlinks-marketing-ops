<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$layout    = HMO_Event_Detail_Layout::get();
$back_link = HMO_Event_Detail_Layout::back_link();
$labels    = HMO_Event_Detail_Layout::movable_labels();
$columns   = array(
	'left'  => 'Left column',
	'right' => 'Right column',
);
?>
<form method="post" action="">
	<?php wp_nonce_field( 'hmo_save_event_detail_layout' ); ?>

	<p>These settings apply to every Event Detail page. Uncheck a panel to hide it. Arrows move Notes, Tools, Insights, and Host contacts up, down, left, and right. Checklist stays at the top of the left column. Call list stays beside Tools. Recent activity stays full width under both columns.</p>

	<h2>Page layout</h2>
	<div class="hmo-layout-board" id="hmo-layout-board">
		<?php foreach ( $columns as $col => $heading ) : ?>
		<section class="hmo-layout-col">
			<h3 class="hmo-layout-col__title"><?php echo esc_html( $heading ); ?></h3>
			<ul class="hmo-layout-list" data-column="<?php echo esc_attr( $col ); ?>">
				<?php if ( $col === 'left' ) : ?>
				<li class="hmo-layout-item hmo-layout-item--locked">
					<label class="hmo-layout-item__main">
						<input type="checkbox" name="hmo_ed_checklist" value="1" <?php checked( 1, (int) $layout['checklist'] ); ?>>
						<span>Checklist</span>
					</label>
					<span class="hmo-layout-item__lock">Stays here</span>
				</li>
				<?php endif; ?>
				<?php foreach ( (array) $layout[ $col . '_order' ] as $key ) :
					if ( ! isset( $labels[ $key ] ) ) {
						continue;
					}
					?>
				<li class="hmo-layout-item" data-panel="<?php echo esc_attr( $key ); ?>">
					<label class="hmo-layout-item__main">
						<input class="hmo-layout-item__show" type="checkbox" name="hmo_ed_<?php echo esc_attr( $key ); ?>" value="1" <?php checked( 1, (int) $layout[ $key ] ); ?>>
						<span><?php echo esc_html( $labels[ $key ] ); ?></span>
					</label>
					<?php if ( $key === 'tools' ) : ?>
					<label class="hmo-layout-item__sub">
						<input type="checkbox" name="hmo_ed_call_list" value="1" <?php checked( 1, (int) $layout['call_list'] ); ?>>
						Call list sits to the left of Tools
					</label>
					<?php endif; ?>
					<div class="hmo-layout-item__moves">
						<button type="button" class="button" data-move="up" aria-label="Move <?php echo esc_attr( $labels[ $key ] ); ?> up">&uarr;</button>
						<button type="button" class="button" data-move="down" aria-label="Move <?php echo esc_attr( $labels[ $key ] ); ?> down">&darr;</button>
						<button type="button" class="button" data-move="across" aria-label="<?php echo $col === 'left' ? 'Move to right column' : 'Move to left column'; ?>"><?php echo $col === 'left' ? '&rarr;' : '&larr;'; ?></button>
					</div>
					<input type="hidden" data-order-input name="hmo_ed_order_<?php echo esc_attr( $col ); ?>[]" value="<?php echo esc_attr( $key ); ?>">
					<input type="hidden" data-column-input name="hmo_ed_<?php echo esc_attr( $key ); ?>_column" value="<?php echo esc_attr( $col ); ?>">
				</li>
				<?php endforeach; ?>
				<li class="hmo-layout-empty"><?php echo $col === 'left' ? 'No other panels' : 'Nothing in this column'; ?></li>
			</ul>
		</section>
		<?php endforeach; ?>
	</div>

	<div class="hmo-layout-span">
		<label class="hmo-layout-item__main">
			<input type="checkbox" name="hmo_ed_activity" value="1" <?php checked( 1, (int) $layout['activity'] ); ?>>
			<span>Recent activity</span>
		</label>
		<span class="hmo-layout-item__lock">Full width under both columns</span>
	</div>

	<h2>Card titles</h2>
	<p class="description">Text shown on the Event Detail page. These apply everywhere that card or link appears.</p>
	<table class="form-table" role="presentation">
		<tr>
			<th scope="row"><label for="hmo_ed_title_contacts">Host contacts card</label></th>
			<td>
				<input type="text" class="regular-text" id="hmo_ed_title_contacts" name="hmo_ed_title_contacts" value="<?php echo esc_attr( $layout['title_contacts'] ); ?>">
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="hmo_ed_title_insights">Insights card</label></th>
			<td>
				<input type="text" class="regular-text" id="hmo_ed_title_insights" name="hmo_ed_title_insights" value="<?php echo esc_attr( $layout['title_insights'] ); ?>">
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="hmo_ed_title_link_announcement">Announcement link</label></th>
			<td>
				<input type="text" class="regular-text" id="hmo_ed_title_link_announcement" name="hmo_ed_title_link_announcement" value="<?php echo esc_attr( $layout['title_link_announcement'] ); ?>">
				<p class="description">Label for the Hostlinks email / announcement URL inside Insights.</p>
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="hmo_ed_title_link_registration">Registration link</label></th>
			<td>
				<input type="text" class="regular-text" id="hmo_ed_title_link_registration" name="hmo_ed_title_link_registration" value="<?php echo esc_attr( $layout['title_link_registration'] ); ?>">
				<p class="description">Label for the Hostlinks web / registration URL inside Insights.</p>
			</td>
		</tr>
	</table>

	<h2>Blue bar</h2>
	<p class="description">The right-hand slot replaces Current stage. Marketer there is shown for every viewer. Current stage stays an editable dropdown for admins. Open tasks is the count in that same bar.</p>
	<table class="form-table" role="presentation">
		<tr>
			<th scope="row">Open tasks</th>
			<td>
				<label>
					<input type="checkbox" name="hmo_ed_task_count" value="1" <?php checked( 1, (int) $layout['task_count'] ); ?>>
					Show the open-task count
				</label>
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="hmo_ed_bar_right">Right side</label></th>
			<td>
				<select id="hmo_ed_bar_right" name="hmo_ed_bar_right">
					<option value="stage" <?php selected( $layout['bar_right'], 'stage' ); ?>>Current stage</option>
					<option value="marketer" <?php selected( $layout['bar_right'], 'marketer' ); ?>>Marketer</option>
					<option value="hidden" <?php selected( $layout['bar_right'], 'hidden' ); ?>>Hidden</option>
				</select>
			</td>
		</tr>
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
<script>
(function () {
	var board = document.getElementById('hmo-layout-board');
	if (!board) return;

	function list(col) {
		return board.querySelector('.hmo-layout-list[data-column="' + col + '"]');
	}

	function refresh(ul) {
		var items = ul.querySelectorAll('.hmo-layout-item:not(.hmo-layout-item--locked)');
		var col = ul.getAttribute('data-column');
		var empty = ul.querySelector('.hmo-layout-empty');
		if (empty) empty.hidden = items.length > 0;
		items.forEach(function (item, i) {
			var order = item.querySelector('[data-order-input]');
			var column = item.querySelector('[data-column-input]');
			if (order) order.name = 'hmo_ed_order_' + col + '[]';
			if (column) column.value = col;
			var up = item.querySelector('[data-move="up"]');
			var down = item.querySelector('[data-move="down"]');
			var across = item.querySelector('[data-move="across"]');
			if (up) up.disabled = i === 0;
			if (down) down.disabled = i === items.length - 1;
			if (across) {
				var toRight = col === 'left';
				across.innerHTML = toRight ? '\u2192' : '\u2190';
				across.setAttribute('aria-label', toRight ? 'Move to right column' : 'Move to left column');
			}
		});
	}

	function refreshAll() {
		refresh(list('left'));
		refresh(list('right'));
	}

	board.addEventListener('click', function (e) {
		var btn = e.target.closest('[data-move]');
		if (!btn || btn.disabled) return;
		var item = btn.closest('.hmo-layout-item');
		var ul = item.parentElement;
		var move = btn.getAttribute('data-move');
		if (move === 'up' && item.previousElementSibling && !item.previousElementSibling.classList.contains('hmo-layout-item--locked')) {
			ul.insertBefore(item, item.previousElementSibling);
		} else if (move === 'down' && item.nextElementSibling && !item.nextElementSibling.classList.contains('hmo-layout-empty')) {
			ul.insertBefore(item.nextElementSibling, item);
		} else if (move === 'across') {
			var dest = list(ul.getAttribute('data-column') === 'left' ? 'right' : 'left');
			var empty = dest.querySelector('.hmo-layout-empty');
			dest.insertBefore(item, empty);
		}
		refreshAll();
	});

	refreshAll();
})();
</script>
