<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use WpAnnouncementBar\RestController;
use WpAnnouncementBar\Settings;

final class RestControllerTest extends TestCase {
	public function test_status_payload_exposes_banner_state_and_version(): void {
		$payload = RestController::status_payload( Settings::defaults() );

		$this->assertTrue( $payload['enabled'] );
		$this->assertSame( 'info', $payload['style'] );
		$this->assertSame( '1.0.0', $payload['version'] );
		$this->assertNotEmpty( $payload['message'] );
	}
}
