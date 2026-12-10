<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use WpAnnouncementBar\Renderer;
use WpAnnouncementBar\Settings;

final class RendererTest extends TestCase {
	public function test_renders_banner_with_cta_and_escaped_message(): void {
		$html = Renderer::render_html(
			array_merge(
				Settings::defaults(),
				array(
					'message' => 'Alert <script>xss</script>',
					'style'   => 'warning',
				)
			)
		);

		$this->assertStringContainsString( 'wp-announcement-bar--warning', $html );
		$this->assertStringContainsString( '&lt;script&gt;xss&lt;/script&gt;', $html );
		$this->assertStringNotContainsString( '<script>', $html );
		$this->assertStringContainsString( 'wp-announcement-bar__cta', $html );
	}

	public function test_returns_empty_string_when_disabled(): void {
		$html = Renderer::render_html(
			array_merge( Settings::defaults(), array( 'enabled' => false ) )
		);

		$this->assertSame( '', $html );
	}

	public function test_renders_maintenance_style_class_on_root_element(): void {
		$html = Renderer::render_html(
			array_merge(
				Settings::defaults(),
				array(
					'style' => 'maintenance',
				)
			)
		);

		$this->assertStringContainsString( '<div class="wp-announcement-bar wp-announcement-bar--maintenance"', $html );
		$this->assertStringContainsString( 'wp-announcement-bar--maintenance', $html );
	}

	public function test_dismissible_close_button_includes_data_attributes(): void {
		$html = Renderer::render_html(
			array_merge(
				Settings::defaults(),
				array(
					'dismissible' => true,
				)
			)
		);

		$this->assertStringContainsString( '<button class="wp-announcement-bar__close"', $html );
		$this->assertStringContainsString( 'data-dismiss-key="wp_announcement_bar_dismissed"', $html );
		$this->assertStringContainsString( 'data-dismiss-ttl="86400000"', $html );
		$this->assertStringContainsString( 'aria-label="Dismiss announcement"', $html );
	}

	public function test_close_button_absent_when_dismissible_disabled(): void {
		$html = Renderer::render_html(
			array_merge(
				Settings::defaults(),
				array(
					'dismissible' => false,
				)
			)
		);

		$this->assertStringNotContainsString( 'wp-announcement-bar__close', $html );
		$this->assertStringNotContainsString( '<button', $html );
	}
}
