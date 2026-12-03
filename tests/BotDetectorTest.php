<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class BotDetectorTest extends TestCase {

	protected function tearDown(): void {
		unset( $_SERVER['HTTP_USER_AGENT'] );
	}

	public function testDetectsGooglebot(): void {
		$_SERVER['HTTP_USER_AGENT'] = 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)';
		$detector = new MultiGeo_Bot_Detector();

		$this->assertTrue( $detector->is_googlebot() );
		$this->assertFalse( $detector->is_yandexbot() );
		$this->assertTrue( $detector->is_search_bot() );
	}

	public function testDetectsYandexBot(): void {
		$_SERVER['HTTP_USER_AGENT'] = 'Mozilla/5.0 (compatible; YandexBot/3.0; +http://yandex.com/bots)';
		$detector = new MultiGeo_Bot_Detector();

		$this->assertFalse( $detector->is_googlebot() );
		$this->assertTrue( $detector->is_yandexbot() );
		$this->assertTrue( $detector->is_search_bot() );
	}

	public function testDetectsBingbotAsSearchBot(): void {
		$_SERVER['HTTP_USER_AGENT'] = 'Mozilla/5.0 (compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm)';
		$detector = new MultiGeo_Bot_Detector();

		$this->assertFalse( $detector->is_googlebot() );
		$this->assertFalse( $detector->is_yandexbot() );
		$this->assertTrue( $detector->is_search_bot() );
	}

	public function testRegularBrowserIsNotDetectedAsBot(): void {
		$_SERVER['HTTP_USER_AGENT'] = 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 Chrome/125.0.0.0 Safari/537.36';
		$detector = new MultiGeo_Bot_Detector();

		$this->assertFalse( $detector->is_googlebot() );
		$this->assertFalse( $detector->is_yandexbot() );
		$this->assertFalse( $detector->is_search_bot() );
	}

	public function testEmptyUserAgentIsNotDetectedAsBot(): void {
		unset( $_SERVER['HTTP_USER_AGENT'] );
		$detector = new MultiGeo_Bot_Detector();

		$this->assertFalse( $detector->is_googlebot() );
		$this->assertFalse( $detector->is_yandexbot() );
		$this->assertFalse( $detector->is_search_bot() );
	}
}
