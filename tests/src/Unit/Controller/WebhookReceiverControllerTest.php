<?php

namespace Drupal\Tests\webhook_receiver\Unit\Controller;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\webhook_receiver\Controller\WebhookReceiverController;

/**
 * Test WebhookReceiverController.
 *
 * @group webhook_receiver
 */
#[Group('webhook_receiver')]
class WebhookReceiverControllerTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(WebhookReceiverController::class)
      // [] no methods are mocked; otherwise list the methods here.
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

}
