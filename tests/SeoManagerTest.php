<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class SeoManagerTest extends TestCase {

	protected function setUp(): void {
		$GLOBALS['wpmg_test_posts']     = array();
		$GLOBALS['wpmg_test_post_meta'] = array();
		$GLOBALS['wpmg_test_is_front']  = false;
		$GLOBALS['wpmg_test_is_home']   = false;
		$GLOBALS['wpmg_test_is_admin']  = false;
		unset( $_SERVER['HTTP_USER_AGENT'], $_SERVER['REQUEST_URI'] );
	}

	public function testNormalizesIsoHreflangCodes(): void {
		$manager = new MultiGeo_Seo_Manager( new MultiGeo_Bot_Detector(), array() );

		$this->assertSame( 'ru-KZ', $manager->get_hreflang_code( 'kz' ) );
		$this->assertSame( 'en-CA', $manager->get_hreflang_code( 'ca' ) );
		$this->assertSame( 'pt-BR', $manager->get_hreflang_code( 'pt-br' ) );
		$this->assertSame( 'ru', $manager->get_hreflang_code( 'ru' ) );
	}

	public function testCollectsRegionalVersionsFromOptionsAndPosts(): void {
		$page            = new stdClass();
		$page->ID        = 42;
		$page->post_name = 'br';

		$GLOBALS['wpmg_test_posts']               = array( $page );
		$GLOBALS['wpmg_test_post_meta'][42]       = array(
			'_wpmg_is_replicated_front' => '1',
			'_wpmg_geo_code'            => 'pt-br',
		);

		$manager = new MultiGeo_Seo_Manager(
			new MultiGeo_Bot_Detector(),
			array(
				'target_slug' => 'kz',
				'target_geo'  => 'ru-kz',
			)
		);

		$this->assertSame(
			array(
				'kz' => 'ru-kz',
				'br' => 'pt-br',
			),
			$manager->get_all_regional_versions()
		);
	}

	public function testUpdatesHtmlLangAttributeForRegionalRoute(): void {
		$_SERVER['REQUEST_URI'] = '/ca/';

		$manager = new MultiGeo_Seo_Manager(
			new MultiGeo_Bot_Detector(),
			array(
				'target_slug' => 'ca',
				'target_geo'  => 'en-ca',
			)
		);

		$this->assertSame(
			'dir="ltr" lang="en-CA"',
			$manager->filter_language_attributes( 'dir="ltr" lang="ru-RU"' )
		);
	}

	public function testOutputsTargetCanonicalAndHreflangForGooglebotOnRoot(): void {
		$_SERVER['HTTP_USER_AGENT'] = 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)';
		$_SERVER['REQUEST_URI']     = '/';
		$GLOBALS['wpmg_test_is_front'] = true;

		$manager = new MultiGeo_Seo_Manager(
			new MultiGeo_Bot_Detector(),
			array(
				'target_slug' => 'kz',
				'target_geo'  => 'ru-kz',
			)
		);

		ob_start();
		$manager->output_seo_tags();
		$output = (string) ob_get_clean();

		$this->assertStringContainsString( '<link rel="alternate" hreflang="x-default" href="https://example.com/" />', $output );
		$this->assertStringContainsString( '<link rel="alternate" hreflang="ru-KZ" href="https://example.com/kz/" />', $output );
		$this->assertStringContainsString( '<link rel="canonical" href="https://example.com/kz/" />', $output );
	}

	public function testOutputsRootCanonicalForYandexBotOnRoot(): void {
		$_SERVER['HTTP_USER_AGENT'] = 'Mozilla/5.0 (compatible; YandexBot/3.0; +http://yandex.com/bots)';
		$_SERVER['REQUEST_URI']     = '/';
		$GLOBALS['wpmg_test_is_front'] = true;

		$manager = new MultiGeo_Seo_Manager(
			new MultiGeo_Bot_Detector(),
			array(
				'target_slug' => 'kz',
				'target_geo'  => 'ru-kz',
			)
		);

		ob_start();
		$manager->output_seo_tags();
		$output = (string) ob_get_clean();

		$this->assertStringContainsString( '<link rel="canonical" href="https://example.com/" />', $output );
	}
}
