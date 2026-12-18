<?php

namespace Drupal\Tests\webhook_receiver\Unit;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\webhook_receiver\WebhookReceiver;

/**
 * Test WebhookReceiver.
 *
 * @group webhook_receiver
 */
#[Group('webhook_receiver')]
class WebhookReceiverTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(WebhookReceiver::class)
      // [] no methods are mocked; otherwise list the methods here.
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

}
