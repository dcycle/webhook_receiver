<?php

namespace Drupal\Tests\webhook_receiver\Unit;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\webhook_receiver\WebhookReceiverPluginManager;

/**
 * Test WebhookReceiverPluginManager.
 *
 * @group webhook_receiver
 */
#[Group('webhook_receiver')]
class WebhookReceiverPluginManagerTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(WebhookReceiverPluginManager::class)
      // [] no methods are mocked; otherwise list the methods here.
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

}
