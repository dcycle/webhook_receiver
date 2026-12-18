<?php

namespace Drupal\Tests\webhook_receiver\Unit\Utilities;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\webhook_receiver\Utilities\Singleton;

// @codingStandardsIgnoreStart
class DummySingletonObject {
  use Singleton;

}
// @codingStandardsIgnoreEnd

/**
 * Test Singleton.
 *
 * @group webhook_receiver
 */
#[Group('webhook_receiver')]
class SingletonTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $this->assertTrue(DummySingletonObject::instance() === DummySingletonObject::instance());
  }

}
