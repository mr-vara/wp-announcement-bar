<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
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
}
