<?php

namespace Drupal\Tests\webhook_receiver\Unit\Annotation;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\webhook_receiver\Annotation\WebhookReceiverPluginAnnotation;

/**
 * Test WebhookReceiverPluginAnnotation.
 *
 * @group webhook_receiver
 */
#[Group('webhook_receiver')]
class WebhookReceiverPluginAnnotationTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(WebhookReceiverPluginAnnotation::class)
      // [] no methods are mocked; otherwise list the methods here.
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

}
