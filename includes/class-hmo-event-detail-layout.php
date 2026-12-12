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
			'stage_bar'        => 1,
			'bar_right'        => 'stage',
			'notes_column'     => 'right',
			'tools_column'     => 'right',
			'insights_column'  => 'right',
			'contacts_column'  => 'right',
			'back_label'       => 'Back to Marketing Ops',
			'back_url'         => '',
			'back_url_is_set'  => 0,
		);
	}

	/**
	 * @return array<string,mixed>
	 */
	public static function get(): array {
		$saved = get_option( self::OPTION, array() );
		$saved = is_array( $saved ) ? $saved : array();
		$layout = array_merge( self::defaults(), $saved );

		foreach ( array( 'checklist', 'call_list', 'notes', 'tools', 'insights', 'contacts', 'activity', 'stage_bar', 'back_url_is_set' ) as $flag ) {
			$layout[ $flag ] = empty( $layout[ $flag ] ) ? 0 : 1;
		}
		foreach ( array( 'notes_column', 'tools_column', 'insights_column', 'contacts_column' ) as $col ) {
			$layout[ $col ] = ( $layout[ $col ] === 'left' ) ? 'left' : 'right';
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

	public static function save_from_post(): void {
		$flags = array( 'checklist', 'call_list', 'notes', 'tools', 'insights', 'contacts', 'activity' );
		$clean = self::defaults();
		foreach ( $flags as $flag ) {
			$clean[ $flag ] = isset( $_POST[ 'hmo_ed_' . $flag ] ) ? 1 : 0;
		}
		foreach ( array( 'notes', 'tools', 'insights', 'contacts' ) as $panel ) {
			$col = sanitize_key( wp_unslash( (string) ( $_POST[ 'hmo_ed_' . $panel . '_column' ] ?? 'right' ) ) );
			$clean[ $panel . '_column' ] = ( $col === 'left' ) ? 'left' : 'right';
		}
		$bar_right = sanitize_key( wp_unslash( (string) ( $_POST['hmo_ed_bar_right'] ?? 'stage' ) ) );
		$clean['bar_right'] = in_array( $bar_right, array( 'stage', 'marketer', 'hidden' ), true ) ? $bar_right : 'stage';
		$clean['stage_bar'] = ( $clean['bar_right'] === 'stage' ) ? 1 : 0;
		$clean['back_label']      = sanitize_text_field( wp_unslash( (string) ( $_POST['hmo_ed_back_label'] ?? '' ) ) );
		$clean['back_url']        = esc_url_raw( trim( (string) wp_unslash( $_POST['hmo_ed_back_url'] ?? '' ) ) );
		$clean['back_url_is_set'] = 1;
		update_option( self::OPTION, $clean );
	}
}
