<?php

use Grav\Common\Grav;
use Grav\Common\Page\Medium\GlobalMedia;
use Grav\Plugin\AiLabelPlugin;
use PHPUnit\Framework\TestCase;

/**
 * The label is drawn into the cache, and core has to take it from there.
 */
class LabelFolderTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        if (method_exists(GlobalMedia::class, 'locate')) {
            require_once dirname(__DIR__) . '/ai-label.php';
            // Grav sets its error handlers the first time, so do it outside the tests.
            Grav::instance()->setup();
        }
    }

    protected function setUp(): void
    {
        if (!method_exists(GlobalMedia::class, 'locate')) {
            $this->markTestSkipped('Needs a Grav install, 2.2.13 or later: set GRAV_ROOT.');
        }
    }

    public function testCoreAcceptsTheLabelAndNothingElseOfTheCache(): void
    {
        $grav = Grav::instance();
        $grav['streams'];
        $plugin = new AiLabelPlugin('ai-label', $grav, $grav['config']);
        $plugin->onPluginsInitialized();

        $label = $plugin->labelFile('generated');

        $this->assertStringStartsWith('cache://', $label);
        $this->assertNotNull(GlobalMedia::locate($label), 'watermark() would ignore the label');
        $this->assertFalse(GlobalMedia::isMediaUri('cache://compiled'));
        $this->assertFalse(GlobalMedia::isMediaUri('cache://images'));
    }
}
