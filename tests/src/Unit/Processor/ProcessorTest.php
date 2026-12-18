<?php

namespace Drupal\Tests\webhook_receiver\Unit\Processor;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\webhook_receiver\Processor\Processor;

/**
 * Test Processor.
 *
 * @group webhook_receiver
 */
#[Group('webhook_receiver')]
class ProcessorTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(Processor::class)
      // [] no methods are mocked; otherwise list the methods here.
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

}
