<?php

namespace WpAnnouncementBar;

class Settings {
	public const OPTION_NAME = 'wp_announcement_bar_options';
	public const ALLOWED_STYLES = array( 'info', 'warning', 'promo', 'maintenance' );

	/**
	 * @return array{enabled: bool, message: string, style: string, cta_text: string, cta_url: string, dismissible: bool}
	 */
	public static function defaults(): array {
		return array(
			'enabled'     => true,
			'message'     => 'Welcome! Scheduled maintenance window is Sunday at 02:00 UTC.',
			'style'       => 'info',
			'cta_text'    => 'Status page',
			'cta_url'     => 'https://status.example.com',
			'dismissible' => false,
		);
	}

	/**
	 * @return array{enabled: bool, message: string, style: string, cta_text: string, cta_url: string, dismissible: bool}
	 */
	public static function get(): array {
		$stored = function_exists( 'get_option' ) ? get_option( self::OPTION_NAME, array() ) : array();
		if ( ! is_array( $stored ) ) {
			$stored = array();
		}
		return array_merge( self::defaults(), $stored );
	}

	/**
	 * @param mixed $input Raw option input from WordPress Settings API.
	 * @return array{enabled: bool, message: string, style: string, cta_text: string, cta_url: string, dismissible: bool}
	 */
	public static function sanitize( $input ): array {
		$defaults = self::defaults();
		if ( ! is_array( $input ) ) {
			return $defaults;
		}

		$clean_text = static function ( $val ): string {
			$str = is_scalar( $val ) ? (string) $val : '';
			return function_exists( 'sanitize_text_field' ) ? sanitize_text_field( $str ) : trim( strip_tags( $str ) );
		};

		$style = isset( $input['style'] ) ? $clean_text( $input['style'] ) : $defaults['style'];
		if ( ! in_array( $style, self::ALLOWED_STYLES, true ) ) {
			$style = $defaults['style'];
		}

		$raw_url = isset( $input['cta_url'] ) ? trim( (string) $input['cta_url'] ) : '';
		$cta_url = '';
		if ( $raw_url !== '' ) {
			$cta_url = function_exists( 'esc_url_raw' ) ? esc_url_raw( $raw_url, array( 'http', 'https' ) ) : ( preg_match( '/^https?:\/\//i', $raw_url ) ? $raw_url : '' );
		}

		$message = isset( $input['message'] ) ? $clean_text( $input['message'] ) : $defaults['message'];
		if ( strlen( $message ) > 280 ) {
			$message = substr( $message, 0, 280 );
		}

		return array(
			'enabled'     => ! empty( $input['enabled'] ),
			'message'     => $message,
			'style'       => $style,
			'cta_text'    => isset( $input['cta_text'] ) ? substr( $clean_text( $input['cta_text'] ), 0, 60 ) : '',
			'cta_url'     => $cta_url,
			'dismissible' => ! empty( $input['dismissible'] ),
		);
	}

	public static function register_menu(): void {
		add_options_page(
			'Announcement Bar',
			'Announcement Bar',
			'manage_options',
			'wp-announcement-bar',
			array( self::class, 'render_page' )
		);
	}

	public static function register_settings(): void {
		register_setting(
			'wp_announcement_bar_group',
			self::OPTION_NAME,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( self::class, 'sanitize' ),
				'default'           => self::defaults(),
			)
		);
	}

	public static function render_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$opts = self::get();
		?>
		<div class="wrap">
			<h1>WP Announcement Bar</h1>
			<form method="post" action="options.php">
				<?php settings_fields( 'wp_announcement_bar_group' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row">Enable banner</th>
						<td><input type="checkbox" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[enabled]" value="1" <?php checked( $opts['enabled'] ); ?> /></td>
					</tr>
					<tr>
						<th scope="row">Message</th>
						<td><input type="text" class="regular-text" maxlength="280" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[message]" value="<?php echo esc_attr( $opts['message'] ); ?>" /></td>
					</tr>
					<tr>
						<th scope="row">Style</th>
						<td>
							<select name="<?php echo esc_attr( self::OPTION_NAME ); ?>[style]">
								<?php foreach ( self::ALLOWED_STYLES as $style ) : ?>
									<option value="<?php echo esc_attr( $style ); ?>" <?php selected( $opts['style'], $style ); ?>><?php echo esc_html( ucfirst( $style ) ); ?></option>
								<?php endforeach; ?>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row">CTA label</th>
						<td><input type="text" class="regular-text" maxlength="60" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[cta_text]" value="<?php echo esc_attr( $opts['cta_text'] ); ?>" /></td>
					</tr>
					<tr>
						<th scope="row">CTA URL</th>
						<td><input type="url" class="regular-text" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[cta_url]" value="<?php echo esc_attr( $opts['cta_url'] ); ?>" /></td>
					</tr>
					<tr>
						<th scope="row">Dismissible</th>
						<td><input type="checkbox" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[dismissible]" value="1" <?php checked( $opts['dismissible'] ); ?> /></td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}
