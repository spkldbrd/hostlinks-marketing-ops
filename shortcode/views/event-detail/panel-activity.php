		<div class="hmo-detail-panel">
			<h2 class="hmo-panel-title">Recent Activity</h2>
			<?php
			global $wpdb;
			$activity = $wpdb->get_results( $wpdb->prepare(
				"SELECT a.*, u.display_name
				 FROM {$wpdb->prefix}hmo_event_activity a
				 LEFT JOIN {$wpdb->users} u ON a.user_id = u.ID
				 WHERE a.hostlinks_event_id = %d
				 ORDER BY a.created_at DESC
				 LIMIT 20",
				(int) $event->eve_id
			) );
			?>
			<?php if ( empty( $activity ) ) : ?>
				<p class="hmo-notice">No activity yet.</p>
			<?php else : ?>
			<ul class="hmo-activity-list">
				<?php foreach ( $activity as $item ) : ?>
				<li class="hmo-activity-item">
					<span class="hmo-activity-time"><?php echo esc_html( date_i18n( 'M j, Y g:i a', strtotime( $item->created_at ) ) ); ?></span>
					<span class="hmo-activity-user"><?php echo esc_html( $item->display_name ?: 'System' ); ?></span>
					<span class="hmo-activity-summary"><?php echo esc_html( $item->activity_summary ); ?></span>
				</li>
				<?php endforeach; ?>
			</ul>
			<?php endif; ?>
		</div>
