<div class="hmo-detail-panel hmo-detail-col-side">
	<h2 class="hmo-panel-title"><?php echo esc_html( HMO_Event_Detail_Layout::label( is_array( $ed ?? null ) ? $ed : array(), 'title_contacts' ) ); ?></h2>
	<?php
	$contacts = array();
	if ( ! empty( $event->host_contacts ) ) {
		$decoded = json_decode( $event->host_contacts, true );
		if ( is_array( $decoded ) ) {
			$contacts = $decoded;
		}
	}
	?>
	<?php if ( empty( $contacts ) ) : ?>
		<p class="hmo-notice" style="margin-top:0;">No host contacts on this event.</p>
	<?php else : ?>
	<div class="hmo-hotel-cards-grid">
		<?php foreach ( $contacts as $c ) :
			$c_name   = trim( $c['name'] ?? '' );
			$c_title  = trim( $c['title'] ?? '' );
			$c_agency = trim( $c['agency'] ?? '' );
			$c_email  = trim( $c['email'] ?? '' );
			$c_phone  = trim( $c['phone'] ?? '' );
			$c_phone2 = trim( $c['phone2'] ?? '' );
			$c_public = ! empty( $c['include_in_email'] );
			$c_dnl1   = ! empty( $c['dnl_phone'] );
			$c_dnl2   = ! empty( $c['dnl_phone2'] );
			if ( ! $c_name && ! $c_agency && ! $c_email ) {
				continue;
			}
			?>
		<div class="hmo-hotel-card">
			<div class="hmo-hotel-card__name">
				<?php echo esc_html( $c_name ?: $c_agency ); ?>
				<?php if ( $c_name && ! $c_public ) : ?>
					<span class="hmo-dnp-badge">DO NOT PUBLISH</span>
				<?php endif; ?>
			</div>
			<?php if ( $c_title ) : ?>
				<div class="hmo-hotel-card__row"><?php echo esc_html( $c_title ); ?></div>
			<?php endif; ?>
			<?php if ( $c_name && $c_agency ) : ?>
				<div class="hmo-hotel-card__row"><?php echo esc_html( $c_agency ); ?></div>
			<?php endif; ?>
			<?php if ( $c_email ) : ?>
				<div class="hmo-hotel-card__row">
					<a href="mailto:<?php echo esc_attr( $c_email ); ?>"><?php echo esc_html( $c_email ); ?></a>
				</div>
			<?php endif; ?>
			<?php if ( $c_phone || $c_phone2 ) : ?>
				<div class="hmo-hotel-card__row">
					<?php if ( $c_phone ) : ?>
						<?php if ( $c_dnl1 ) : ?>
							<span class="hmo-dnp-badge">DO NOT PUBLISH</span>
						<?php else : ?>
							<span><?php echo esc_html( $c_phone ); ?></span>
						<?php endif; ?>
					<?php endif; ?>
					<?php if ( $c_phone2 ) : ?>
						<?php if ( $c_phone ) : ?><span class="hmo-contact-card__phone-sep">&bull;</span><?php endif; ?>
						<?php if ( $c_dnl2 ) : ?>
							<span class="hmo-dnp-badge">DO NOT PUBLISH</span>
						<?php else : ?>
							<span><?php echo esc_html( $c_phone2 ); ?></span>
						<?php endif; ?>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
</div>
