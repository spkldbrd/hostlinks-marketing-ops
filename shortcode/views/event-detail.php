<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
// Variables: $event, $ops, $checklist, $countdown, $days_left, $days_label, $reg_count, $access

$stored_goal   = $ops ? (int) $ops->registration_goal : 0;
$goal          = $stored_goal > 0 ? $stored_goal : (int) get_option( 'hmo_default_goal', 25 );
$stage         = $ops ? $ops->workflow_stage : 'event_setup';
$detail_layout = class_exists( 'HMO_Event_Detail_Layout' ) ? HMO_Event_Detail_Layout::get() : array();
$back_link     = class_exists( 'HMO_Event_Detail_Layout' ) ? HMO_Event_Detail_Layout::back_link() : array(
	'label' => 'Back to Marketing Ops',
	'url'   => HMO_Page_URLs::get_dashboard_selector() ?: HMO_Page_URLs::get_dashboard(),
);
$is_admin      = $access->current_user_can_see_all_events();
$is_past_event = $event->eve_start && strtotime( $event->eve_start ) < strtotime( current_time( 'Y-m-d' ) );

// Determine who can edit the registration goal on this event.
$can_edit_goal = current_user_can( 'manage_options' )
	|| ( get_option( 'hmo_goal_edit_marketing_admin', 0 ) && HMO_Access_Service::current_user_is_marketing_admin() )
	|| ( get_option( 'hmo_goal_edit_hostlinks_user', 0 )  && $access->can_view_event( $event->eve_id ) );
?>
<div class="hostlinks-page hmo-frontend hmo-event-detail-page">
	<div class="hostlinks-container">

		<!-- Event Header: days pill + title on left, back button on right -->
		<div class="hmo-detail-header">
			<span class="hmo-risk-pill hmo-risk-pill--<?php echo esc_attr( $countdown->get_risk_level( (int) $days_left, (int) ( $ops ? $ops->open_task_count : 0 ) ) ); ?>">
				<?php echo esc_html( $days_label ); ?> left
			</span>
			<h1 class="hmo-detail-title">
				<?php echo esc_html( $event->cvent_event_title ?: $event->eve_location ); ?>
			</h1>
			<?php if ( $back_link['url'] !== '' && $back_link['label'] !== '' ) : ?>
			<a href="<?php echo esc_url( $back_link['url'] ); ?>" class="hostlinks-btn hmo-detail-back-btn">
				&larr; <?php echo esc_html( $back_link['label'] ); ?>
			</a>
			<?php endif; ?>
		</div>

		<!-- Blue Summary Bar -->
		<div class="hmo-detail-summary hmo-stage-update" data-event-id="<?php echo (int) $event->eve_id; ?>">
			<div class="hmo-detail-stat">
				<span class="hmo-detail-stat__label">Location</span>
				<span class="hmo-detail-stat__value"><?php echo esc_html( $event->eve_location ); ?></span>
			</div>
			<?php if ( $is_admin && ( $detail_layout['bar_right'] ?? 'stage' ) !== 'marketer' ) : ?>
			<div class="hmo-detail-stat">
				<span class="hmo-detail-stat__label">Marketer</span>
				<span class="hmo-detail-stat__value"><?php echo esc_html( $marketer_name ?: ( $ops ? $ops->assigned_marketer_name : '' ) ?: '—' ); ?></span>
			</div>
			<?php endif; ?>
			<div class="hmo-detail-stat">
				<span class="hmo-detail-stat__label">Event Date</span>
				<span class="hmo-detail-stat__value"><?php
				if ( $event->eve_start ) {
					$ts_start = strtotime( $event->eve_start );
					$ts_end   = ( ! empty( $event->eve_end ) && $event->eve_end !== $event->eve_start )
						? strtotime( $event->eve_end ) : null;
					if ( $ts_end ) {
						// Same month+year: "Mar 26-27, 2026". Different month: "Mar 31 – Apr 1, 2026".
						if ( date( 'MY', $ts_start ) === date( 'MY', $ts_end ) ) {
							echo esc_html( date_i18n( 'M j', $ts_start ) . '–' . date_i18n( 'j, Y', $ts_end ) );
						} else {
							echo esc_html( date_i18n( 'M j', $ts_start ) . ' – ' . date_i18n( 'M j, Y', $ts_end ) );
						}
					} else {
						echo esc_html( date_i18n( 'M j, Y', $ts_start ) );
					}
				} else {
					echo '—';
				}
				?></span>
			</div>
			<div class="hmo-detail-stat">
				<span class="hmo-detail-stat__label">Registrations</span>
				<span class="hmo-detail-stat__value">
					<?php echo (int) $reg_count; ?> /
					<?php if ( $can_edit_goal && ! $is_past_event ) : ?>
						<span class="hmo-goal-wrap" data-event-id="<?php echo (int) $event->eve_id; ?>">
							<input type="number" class="hmo-goal-input" min="1"
								value="<?php echo (int) $goal; ?>"
								style="width:64px;padding:2px 4px;font-size:inherit;text-align:center;">
							<button class="hostlinks-btn hmo-goal-save" style="padding:2px 8px;font-size:12px;">Save</button>
							<span class="hmo-goal-status" style="font-size:12px;margin-left:4px;"></span>
						</span>
					<?php else : ?>
						<span><?php echo (int) $goal; ?></span>
						<?php if ( $can_edit_goal && $is_past_event ) : ?>
							<small style="font-size:11px;opacity:.75;">(locked — past event)</small>
						<?php endif; ?>
					<?php endif; ?>
				</span>
			</div>
			<?php if ( ! isset( $detail_layout['task_count'] ) || ! empty( $detail_layout['task_count'] ) ) : ?>
			<div class="hmo-detail-stat">
				<span class="hmo-detail-stat__label">Open Tasks</span>
				<span class="hmo-detail-stat__value" id="hmo-header-open-tasks"><?php echo $ops ? (int) $ops->open_task_count : 0; ?></span>
			</div>
			<?php endif; ?>
			<?php
			$bar_right = $detail_layout['bar_right'] ?? 'stage';
			if ( ! in_array( $bar_right, array( 'stage', 'marketer', 'hidden' ), true ) ) {
				$bar_right = 'stage';
			}
			?>
			<?php if ( $bar_right === 'marketer' ) : ?>
			<div class="hmo-detail-stat">
				<span class="hmo-detail-stat__label">Marketer</span>
				<span class="hmo-detail-stat__value"><?php echo esc_html( $marketer_name ?: ( $ops ? $ops->assigned_marketer_name : '' ) ?: '—' ); ?></span>
			</div>
			<?php elseif ( $bar_right === 'stage' ) : ?>
			<!-- Stage selector on the right (admins only; auto-saves on change) -->
			<?php if ( $is_admin ) : ?>
			<div class="hmo-detail-stat hmo-detail-stat--stage-selector">
				<span class="hmo-detail-stat__label">Current Stage <span class="hmo-inline-status" style="font-weight:400;font-size:0.75rem;margin-left:4px;opacity:.85;"></span></span>
				<select class="hmo-stage-select">
					<?php $stage_num = 1; foreach ( HMO_Checklist_Templates::get_stage_order() as $s ) : ?>
						<option value="<?php echo esc_attr( $s ); ?>" <?php selected( $stage, $s ); ?>>
							<?php echo esc_html( $stage_num . '. ' . ucwords( str_replace( '_', ' ', $s ) ) ); ?>
						</option>
					<?php $stage_num++; endforeach; ?>
				</select>
			</div>
			<?php else : ?>
			<div class="hmo-detail-stat">
				<span class="hmo-detail-stat__label">Current Stage</span>
				<span class="hmo-detail-stat__value"><?php
					$stage_order = HMO_Checklist_Templates::get_stage_order();
					$stage_pos   = array_search( $stage, $stage_order, true );
					echo esc_html( ( $stage_pos !== false ? ( $stage_pos + 1 ) . '. ' : '' ) . ucwords( str_replace( '_', ' ', $stage ) ) );
				?></span>
			</div>
			<?php endif; ?>
			<?php endif; ?>
		</div>
		<?php
		$ed        = is_array( $detail_layout ) ? $detail_layout : array();
		$ed_on     = static function ( string $key ) use ( $ed ): bool {
			return ! isset( $ed[ $key ] ) || ! empty( $ed[ $key ] );
		};
		$columns   = array( 'left' => array(), 'right' => array() );
		$panel_dir = __DIR__ . '/event-detail';

		$render_movable = static function ( string $key ) use ( $ed_on, $panel_dir, $event, $ops, $ed ): string {
			ob_start();
			if ( $key === 'tools' ) {
				if ( $ed_on( 'call_list' ) || $ed_on( 'tools' ) ) {
					$side_single = ! ( $ed_on( 'call_list' ) && $ed_on( 'tools' ) );
					echo '<div class="hmo-side-row' . ( $side_single ? ' hmo-side-row--single' : '' ) . '">';
					if ( $ed_on( 'call_list' ) ) {
						include $panel_dir . '/panel-call-list.php';
					}
					if ( $ed_on( 'tools' ) ) {
						include $panel_dir . '/panel-tools.php';
					}
					echo '</div>';
				}
			} elseif ( $ed_on( $key ) ) {
				$file = $panel_dir . '/panel-' . $key . '.php';
				if ( is_readable( $file ) ) {
					include $file;
				}
			}
			return (string) ob_get_clean();
		};

		if ( $ed_on( 'checklist' ) ) {
			ob_start();
			include $panel_dir . '/panel-checklist.php';
			$columns['left'][] = ob_get_clean();
		}

		foreach ( array( 'left', 'right' ) as $side ) {
			$order = $ed[ $side . '_order' ] ?? array();
			if ( ! is_array( $order ) ) {
				$order = array();
			}
			foreach ( $order as $panel_key ) {
				$html = $render_movable( (string) $panel_key );
				if ( $html !== '' ) {
					$columns[ $side ][] = $html;
				}
			}
		}

		$has_left  = $columns['left'] !== array();
		$has_right = $columns['right'] !== array();
		if ( $has_left || $has_right ) :
			?>
		<div class="hmo-detail-two-col<?php echo ( $has_left && $has_right ) ? '' : ' hmo-detail-two-col--single'; ?>">
			<?php if ( $has_left ) : ?>
			<div class="hmo-detail-col-side-wrap">
				<?php echo implode( '', $columns['left'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<?php endif; ?>
			<?php if ( $has_right ) : ?>
			<div class="hmo-detail-col-side-wrap">
				<?php echo implode( '', $columns['right'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<?php endif; ?>
		</div>
			<?php
		endif;

		if ( $ed_on( 'activity' ) ) {
			include $panel_dir . '/panel-activity.php';
		}
		?>

	</div><!-- .hostlinks-container -->
</div><!-- .hostlinks-page -->
