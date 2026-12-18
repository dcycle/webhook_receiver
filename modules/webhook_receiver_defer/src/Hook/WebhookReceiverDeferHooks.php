<?php

namespace Drupal\webhook_receiver_defer\Hook;

use Drupal\webhook_receiver_defer\WebhookReceiverDefer;
use Drupal\Core\Hook\Attribute\Hook;

/**
 * Hook implementations for webhook_receiver_defer.
 */
class WebhookReceiverDeferHooks {

  /**
   * Implements hook_cron().
   */
  #[Hook('cron')]
  public function cron() {
    webhook_receiver_defer()->hookCron();
  }

}
