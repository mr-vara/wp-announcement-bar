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
}
