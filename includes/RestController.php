<?php

namespace WpAnnouncementBar;

class RestController {
	public const NAMESPACE = 'announcement-bar/v1';

	public static function register_routes(): void {
		register_rest_route(
			self::NAMESPACE,
			'/status',
			array(
				'methods'             => 'GET',
				'callback'            => array( self::class, 'get_status' ),
				'permission_callback' => '__return_true',
			)
		);
	}

	/**
	 * @return array{enabled: bool, message: string, style: string, cta_text: string, cta_url: string, dismissible: bool, version: string}
	 */
	public static function status_payload( ?array $options = null ): array {
		$opts = $options ?? Settings::get();
		return array(
			'enabled'     => (bool) $opts['enabled'],
			'message'     => (string) $opts['message'],
			'style'       => (string) $opts['style'],
			'cta_text'    => (string) $opts['cta_text'],
			'cta_url'     => (string) $opts['cta_url'],
			'dismissible' => (bool) $opts['dismissible'],
			'version'     => defined( 'WP_ANNOUNCEMENT_BAR_VERSION' ) ? WP_ANNOUNCEMENT_BAR_VERSION : '1.0.0',
		);
	}

	public static function get_status() {
		$payload = self::status_payload();
		return class_exists( '\WP_REST_Response' ) ? new \WP_REST_Response( $payload, 200 ) : $payload;
	}
}
