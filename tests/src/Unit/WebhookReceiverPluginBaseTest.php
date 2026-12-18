<?php

namespace Drupal\Tests\webhook_receiver\Unit;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\webhook_receiver\WebhookReceiverPluginBase;

/**
 * Test WebhookReceiverPluginBase.
 *
 * @group webhook_receiver
 */
#[Group('webhook_receiver')]
class WebhookReceiverPluginBaseTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(WebhookReceiverPluginBase::class)
      // [] no methods are mocked; otherwise list the methods here.
      ->onlyMethods(NULL)
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

}
