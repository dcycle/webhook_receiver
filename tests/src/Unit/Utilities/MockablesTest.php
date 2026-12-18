<?php

namespace Drupal\Tests\webhook_receiver\Unit\Utilities;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\webhook_receiver\Utilities\Mockables;

// @codingStandardsIgnoreStart
class DummyMockablesObject {
  use Mockables;

}
// @codingStandardsIgnoreEnd

/**
 * Test Mockables.
 *
 * @group webhook_receiver
 */
#[Group('webhook_receiver')]
class MockablesTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = new DummyMockablesObject();

    $this->assertTrue(is_object($object));
  }

}
