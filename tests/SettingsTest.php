<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use WpAnnouncementBar\Renderer;
use WpAnnouncementBar\Settings;

final class SettingsTest extends TestCase {
	public function test_sanitize_accepts_valid_values(): void {
		$out = Settings::sanitize(
			array(
				'enabled'     => '1',
				'message'     => 'Planned upgrade at 03:00 UTC',
				'style'       => 'warning',
				'cta_text'    => 'Details',
				'cta_url'     => 'https://status.example.com/upgrade',
				'dismissible' => '1',
			)
		);

		$this->assertTrue( $out['enabled'] );
		$this->assertSame( 'Planned upgrade at 03:00 UTC', $out['message'] );
		$this->assertSame( 'warning', $out['style'] );
		$this->assertSame( 'Details', $out['cta_text'] );
		$this->assertSame( 'https://status.example.com/upgrade', $out['cta_url'] );
		$this->assertTrue( $out['dismissible'] );
	}

	public function test_sanitize_rejects_unknown_style_and_javascript_url(): void {
		$out = Settings::sanitize(
			array(
				'enabled'  => true,
				'message'  => '<b>Hello</b> world',
				'style'    => 'rainbow',
				'cta_url'  => 'javascript:alert(1)',
				'cta_text' => 'Click',
			)
		);

		$this->assertSame( 'info', $out['style'] );
		$this->assertSame( '', $out['cta_url'] );
		$this->assertSame( 'Hello world', $out['message'] );
	}

	public function test_sanitize_accepts_maintenance_style_without_fallback(): void {
		$out = Settings::sanitize(
			array(
				'enabled' => '1',
				'message' => 'Emergency maintenance in progress',
				'style'   => 'maintenance',
			)
		);

		$this->assertSame( 'maintenance', $out['style'] );
	}

	public function test_dismissible_sanitized_true_renders_close_button_markup(): void {
		$out = Settings::sanitize(
			array(
				'enabled'     => '1',
				'message'     => 'Scheduled maintenance window',
				'dismissible' => '1',
			)
		);

		$this->assertTrue( $out['dismissible'] );

		$html = Renderer::render_html( $out );
		$this->assertStringContainsString( 'wp-announcement-bar__close', $html );
	}
}
