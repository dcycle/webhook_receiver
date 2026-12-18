<?php

namespace Drupal\webhook_receiver\Attribute;

use Drupal\Component\Plugin\Attribute\Plugin;

/**
 * Defines an Webhook Receiver Plugin attribute.
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
class WebhookReceiverPluginAttribute extends Plugin {

  /**
   * A brief, human-readable description of the plugin.
   *
   * @var string|\Drupal\Core\StringTranslation\TranslatableMarkup
   */
  public $description;

  /**
   * Examples of how to use the plugin.
   *
   * @var array
   */
  public $examples;

  /**
   * How this plugin should be ordered.
   *
   * @var float
   */
  public $weight;

  /**
   * Constructs an EntityInheritPlugin attribute.
   *
   * @param string $id
   *   The plugin ID.
   * @param string|\Drupal\Core\StringTranslation\TranslatableMarkup|null $description
   *   A brief description of the plugin.
   * @param array $examples
   *   Examples of how to use the plugin.
   * @param float $weight
   *   The plugin weight.
   */
  public function __construct(
    string $id,
    $description = NULL,
    array $examples = [],
    float $weight = 0,
  ) {
    parent::__construct($id);

    $this->description = $description;
    $this->examples = $examples;
    $this->weight = $weight;
  }

}
