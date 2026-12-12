		<div class="hmo-detail-panel hmo-detail-col-main">
			<h2 class="hmo-panel-title">Checklist</h2>

			<?php foreach ( $checklist as $stage_key => $stage_data ) :
				$tasks      = $stage_data['tasks'];
				$total      = count( $tasks );
				$done       = count( array_filter( $tasks, fn( $t ) => $t->status === 'complete' ) );
				$pct        = $total ? round( ( $done / $total ) * 100 ) : 0;
				$open_count = $total - $done;
			?>
			<div class="hmo-accordion <?php echo $stage_key === $stage ? 'hmo-accordion--open' : ''; ?>"
				data-stage="<?php echo esc_attr( $stage_key ); ?>">
				<div class="hmo-accordion__header">
					<span class="hmo-accordion__title"><?php echo esc_html( $stage_data['stage_label'] ); ?></span>
					<span class="hmo-accordion__meta"><?php echo (int) $open_count; ?> open &bull; <?php echo (int) $pct; ?>%</span>
					<span class="hmo-accordion__arrow">&#9660;</span>
				</div>
				<div class="hmo-accordion__body">
					<?php if ( empty( $tasks ) ) : ?>
						<p class="hmo-notice">No tasks for this stage.</p>
					<?php else : ?>
					<div class="hmo-task-list">
						<?php foreach ( $tasks as $task ) :
							$is_complete  = $task->status === 'complete';
							$cb_id        = 'hmo-task-cb-' . (int) $task->id;
							$completed_by = '';
							if ( $is_complete && $task->completed_by_user_id ) {
								$u = get_userdata( (int) $task->completed_by_user_id );
								if ( $u ) { $completed_by = $u->display_name; }
							}
						?>
						<div class="hmo-task <?php echo $is_complete ? 'hmo-task--complete' : ''; ?>"
							data-task-id="<?php echo (int) $task->id; ?>">
							<div class="hmo-task__check-row">
								<input type="checkbox"
									id="<?php echo esc_attr( $cb_id ); ?>"
									class="hmo-task-toggle"
									data-task-id="<?php echo (int) $task->id; ?>"
									<?php checked( $is_complete ); ?>>
								<label for="<?php echo esc_attr( $cb_id ); ?>" class="hmo-task__label">
									<?php echo esc_html( $task->task_label ); ?>
								</label>
								<span class="hmo-task__saving" style="display:none;">&#8987;</span>
							</div>
							<?php if ( $task->task_description ) : ?>
								<div class="hmo-task__desc"><?php echo esc_html( $task->task_description ); ?></div>
							<?php endif; ?>
							<div class="hmo-task__completed-by"<?php echo ( $is_complete && $task->completed_at ) ? '' : ' style="display:none;"'; ?>>
								<?php if ( $is_complete && $task->completed_at ) : ?>
								Completed <?php echo esc_html( date_i18n( 'M j', strtotime( $task->completed_at ) ) ); ?>
								<?php if ( $completed_by ) : ?> by <?php echo esc_html( $completed_by ); ?><?php endif; ?>
								<?php endif; ?>
							</div>
						<?php if ( ! empty( $task->template_subtasks ) ) : ?>
						<ul class="hmo-task__subtasks">
							<?php foreach ( $task->template_subtasks as $sub ) : ?>
							<li class="hmo-task__subtask">
								<span class="hmo-task__subtask-bullet">&#8227;</span>
								<?php echo esc_html( $sub->task_label ); ?>
								<?php if ( $sub->task_description ) : ?>
								<span class="hmo-task__subtask-desc"><?php echo esc_html( $sub->task_description ); ?></span>
								<?php endif; ?>
							</li>
							<?php endforeach; ?>
						</ul>
						<?php endif; ?>
						<div class="hmo-task__note-wrap">
							<textarea class="hmo-task-note-input"
								data-task-id="<?php echo (int) $task->id; ?>"
								placeholder="Add a note…"
								rows="1"><?php echo esc_textarea( $task->completion_note ); ?></textarea>
							<button class="hmo-save-note hostlinks-btn" data-task-id="<?php echo (int) $task->id; ?>">Save</button>
							<span class="hmo-note-status"></span>
						</div>
					</div>
					<?php endforeach; ?>
					</div>
					<?php endif; ?>
				</div>
			</div>
			<?php endforeach; ?>
		</div><!-- .hmo-detail-col-main -->
