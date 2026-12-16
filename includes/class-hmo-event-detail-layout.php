<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Global Event Detail layout: which panels show, which column they use, and the header link.
 */
class HMO_Event_Detail_Layout {

	const OPTION = 'hmo_event_detail_layout';

	/**
	 * @return array<string,mixed>
	 */
	public static function defaults(): array {
		return array(
			'checklist'        => 1,
			'call_list'        => 1,
			'notes'            => 1,
			'tools'            => 1,
			'insights'         => 1,
			'contacts'         => 1,
			'activity'         => 1,
			'task_count'       => 1,
			'stage_bar'        => 1,
			'bar_right'        => 'stage',
			'notes_column'     => 'right',
			'tools_column'     => 'right',
			'insights_column'  => 'right',
			'contacts_column'  => 'right',
			'left_order'       => array(),
			'right_order'      => array( 'tools', 'notes', 'contacts', 'insights' ),
			'back_label'                  => 'Back to Marketing Ops',
			'back_url'                    => '',
			'back_url_is_set'             => 0,
			'title_contacts'              => 'Host Contacts',
			'title_insights'              => 'Insights',
			'title_link_announcement'     => 'Event Announcement',
			'title_link_registration'     => 'Event Info & Registration',
		);
	}

	/**
	 * Editable card/link title from layout option (falls back to default).
	 *
	 * @param array<string,mixed> $layout
	 */
	public static function label( array $layout, string $key ): string {
		$defaults = self::defaults();
		if ( ! array_key_exists( $key, $defaults ) ) {
			return '';
		}
		$val = trim( (string) ( $layout[ $key ] ?? '' ) );
		return $val !== '' ? $val : (string) $defaults[ $key ];
	}

	/**
	 * @return array<string,mixed>
	 */
	public static function get(): array {
		$saved = get_option( self::OPTION, array() );
		$saved = is_array( $saved ) ? $saved : array();
		$layout = array_merge( self::defaults(), $saved );

		foreach ( array( 'checklist', 'call_list', 'notes', 'tools', 'insights', 'contacts', 'activity', 'task_count', 'stage_bar', 'back_url_is_set' ) as $flag ) {
			$layout[ $flag ] = empty( $layout[ $flag ] ) ? 0 : 1;
		}
		$orders = self::normalize_orders( $saved, $layout );
		$layout['left_order']  = $orders['left'];
		$layout['right_order'] = $orders['right'];
		foreach ( self::movable_keys() as $key ) {
			$layout[ $key . '_column' ] = in_array( $key, $orders['left'], true ) ? 'left' : 'right';
		}
		if ( ! array_key_exists( 'bar_right', $saved ) ) {
			$layout['bar_right'] = ( array_key_exists( 'stage_bar', $saved ) && empty( $saved['stage_bar'] ) ) ? 'hidden' : 'stage';
		}
		if ( ! in_array( $layout['bar_right'], array( 'stage', 'marketer', 'hidden' ), true ) ) {
			$layout['bar_right'] = 'stage';
		}
		$layout['stage_bar'] = ( $layout['bar_right'] === 'stage' ) ? 1 : 0;
		$layout['back_label'] = sanitize_text_field( (string) $layout['back_label'] );
		$layout['back_url']   = esc_url_raw( (string) $layout['back_url'] );
		foreach ( array( 'title_contacts', 'title_insights', 'title_link_announcement', 'title_link_registration' ) as $title_key ) {
			$layout[ $title_key ] = sanitize_text_field( (string) $layout[ $title_key ] );
			if ( $layout[ $title_key ] === '' ) {
				$layout[ $title_key ] = (string) self::defaults()[ $title_key ];
			}
		}

		return $layout;
	}

	/**
	 * Header link above the blue bar. An empty URL hides the link.
	 * Until an admin saves the layout, the URL falls back to the Marketing Ops hub.
	 *
	 * @return array{label:string,url:string}
	 */
	public static function back_link(): array {
		$layout = self::get();
		$url    = $layout['back_url'];
		if ( ! $layout['back_url_is_set'] ) {
			$url = HMO_Page_URLs::get_dashboard_selector() ?: HMO_Page_URLs::get_dashboard();
		}
		return array(
			'label' => $layout['back_label'],
			'url'   => $url,
		);
	}

	/**
	 * Panels that can move between the two columns.
	 *
	 * @return array<string,string>
	 */
	public static function movable_labels(): array {
		return array(
			'tools'    => 'Tools',
			'notes'    => 'Notes',
			'contacts' => 'Host contacts',
			'insights' => 'Insights',
		);
	}

	/**
	 * @return string[]
	 */
	public static function movable_keys(): array {
		return array_keys( self::movable_labels() );
	}

	/**
	 * @param array<string,mixed> $saved
	 * @param array<string,mixed> $layout
	 * @return array{left:string[],right:string[]}
	 */
	private static function normalize_orders( array $saved, array $layout ): array {
		$keys  = self::movable_keys();
		$left  = array();
		$right = array();
		$seen  = array();

		$has_saved_order = array_key_exists( 'left_order', $saved ) || array_key_exists( 'right_order', $saved );
		if ( ! $has_saved_order ) {
			foreach ( array( 'tools', 'notes', 'contacts', 'insights' ) as $key ) {
				$col = ( ( $layout[ $key . '_column' ] ?? 'right' ) === 'left' ) ? 'left' : 'right';
				if ( $col === 'left' ) {
					$left[] = $key;
				} else {
					$right[] = $key;
				}
			}
			return array( 'left' => $left, 'right' => $right );
		}

		foreach ( array( 'left', 'right' ) as $col ) {
			$list = $saved[ $col . '_order' ] ?? array();
			if ( ! is_array( $list ) ) {
				continue;
			}
			foreach ( $list as $key ) {
				$key = sanitize_key( (string) $key );
				if ( ! in_array( $key, $keys, true ) || isset( $seen[ $key ] ) ) {
					continue;
				}
				$seen[ $key ] = true;
				if ( $col === 'left' ) {
					$left[] = $key;
				} else {
					$right[] = $key;
				}
			}
		}
		foreach ( $keys as $key ) {
			if ( ! isset( $seen[ $key ] ) ) {
				$right[] = $key;
			}
		}
		return array( 'left' => $left, 'right' => $right );
	}

	public static function save_from_post(): void {
		$flags = array( 'checklist', 'call_list', 'notes', 'tools', 'insights', 'contacts', 'activity', 'task_count' );
		$clean = self::defaults();
		foreach ( $flags as $flag ) {
			$clean[ $flag ] = isset( $_POST[ 'hmo_ed_' . $flag ] ) ? 1 : 0;
		}
		$keys = self::movable_keys();
		$left = array();
		$right = array();
		$seen = array();
		foreach ( array( 'left', 'right' ) as $col ) {
			$posted = $_POST[ 'hmo_ed_order_' . $col ] ?? array();
			if ( ! is_array( $posted ) ) {
				continue;
			}
			foreach ( $posted as $key ) {
				$key = sanitize_key( wp_unslash( (string) $key ) );
				if ( ! in_array( $key, $keys, true ) || isset( $seen[ $key ] ) ) {
					continue;
				}
				$seen[ $key ] = true;
				if ( $col === 'left' ) {
					$left[] = $key;
				} else {
					$right[] = $key;
				}
				$clean[ $key . '_column' ] = $col;
			}
		}
		foreach ( $keys as $key ) {
			if ( ! isset( $seen[ $key ] ) ) {
				$right[] = $key;
				$clean[ $key . '_column' ] = 'right';
			}
		}
		$clean['left_order']  = $left;
		$clean['right_order'] = $right;
		$bar_right = sanitize_key( wp_unslash( (string) ( $_POST['hmo_ed_bar_right'] ?? 'stage' ) ) );
		$clean['bar_right'] = in_array( $bar_right, array( 'stage', 'marketer', 'hidden' ), true ) ? $bar_right : 'stage';
		$clean['stage_bar'] = ( $clean['bar_right'] === 'stage' ) ? 1 : 0;
		$clean['back_label']      = sanitize_text_field( wp_unslash( (string) ( $_POST['hmo_ed_back_label'] ?? '' ) ) );
		$clean['back_url']        = esc_url_raw( trim( (string) wp_unslash( $_POST['hmo_ed_back_url'] ?? '' ) ) );
		$clean['back_url_is_set'] = 1;
		foreach ( array(
			'title_contacts'          => 'hmo_ed_title_contacts',
			'title_insights'          => 'hmo_ed_title_insights',
			'title_link_announcement' => 'hmo_ed_title_link_announcement',
			'title_link_registration' => 'hmo_ed_title_link_registration',
		) as $opt_key => $post_key ) {
			$clean[ $opt_key ] = sanitize_text_field( wp_unslash( (string) ( $_POST[ $post_key ] ?? '' ) ) );
			if ( $clean[ $opt_key ] === '' ) {
				$clean[ $opt_key ] = (string) self::defaults()[ $opt_key ];
			}
		}
		update_option( self::OPTION, $clean );
	}
}
