<?php

namespace WpAnnouncementBar;

class Renderer {
	public static function enqueue_assets(): void {
		$opts = Settings::get();
		if ( empty( $opts['enabled'] ) || $opts['message'] === '' ) {
			return;
		}
		wp_enqueue_style(
			'wp-announcement-bar',
			WP_ANNOUNCEMENT_BAR_URL . 'assets/announcement-bar.css',
			array(),
			WP_ANNOUNCEMENT_BAR_VERSION
		);
		if ( ! empty( $opts['dismissible'] ) ) {
			wp_enqueue_script(
				'wp-announcement-bar',
				WP_ANNOUNCEMENT_BAR_URL . 'assets/announcement-bar.js',
				array(),
				WP_ANNOUNCEMENT_BAR_VERSION,
				true
			);
		}
	}

	/**
	 * Builds the sanitized HTML markup for the announcement bar.
	 *
	 * @param array{enabled: bool, message: string, style: string, cta_text: string, cta_url: string, dismissible: bool}|null $options
	 */
	public static function render_html( ?array $options = null ): string {
		$opts = $options ?? Settings::get();
		if ( empty( $opts['enabled'] ) || trim( $opts['message'] ) === '' ) {
			return '';
		}

		$esc_html = static fn( string $s ): string => function_exists( 'esc_html' ) ? esc_html( $s ) : htmlspecialchars( $s, ENT_QUOTES, 'UTF-8' );
		$esc_attr = static fn( string $s ): string => function_exists( 'esc_attr' ) ? esc_attr( $s ) : htmlspecialchars( $s, ENT_QUOTES, 'UTF-8' );
		$esc_url  = static fn( string $s ): string => function_exists( 'esc_url' ) ? esc_url( $s ) : htmlspecialchars( $s, ENT_QUOTES, 'UTF-8' );

		$style = in_array( $opts['style'], Settings::ALLOWED_STYLES, true ) ? $opts['style'] : 'info';
		$cta   = '';
		if ( ! empty( $opts['cta_text'] ) && ! empty( $opts['cta_url'] ) ) {
			$cta = sprintf(
				' <a class="wp-announcement-bar__cta" href="%s" target="_blank" rel="noopener noreferrer">%s</a>',
				$esc_url( $opts['cta_url'] ),
				$esc_html( $opts['cta_text'] )
			);
		}

		$dismiss = '';
		if ( ! empty( $opts['dismissible'] ) ) {
			$dismiss = ' <button class="wp-announcement-bar__close" type="button" aria-label="Dismiss announcement" data-dismiss-key="wp_announcement_bar_dismissed" data-dismiss-ttl="86400000">&times;</button>';
		}

		return sprintf(
			'<div class="wp-announcement-bar wp-announcement-bar--%s" role="region" aria-label="Site announcement"><div class="wp-announcement-bar__inner"><span class="wp-announcement-bar__message">%s</span>%s%s</div></div>',
			$esc_attr( $style ),
			$esc_html( $opts['message'] ),
			$cta,
			$dismiss
		);
	}

	public static function render(): void {
		echo self::render_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside render_html().
	}
}
