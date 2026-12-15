<?php

declare(strict_types=1);

namespace Drupal\ubc_paragraph_entities\Hook;

use Drupal\Core\Hook\Attribute\Hook;

/**
 * Hook implementations for the UBC Paragraph Entities module.
 */
class UbcParagraphEntitiesHooks {

  /**
   * Implements hook_theme().
   */
  #[Hook('theme')]
  public function theme(array $existing, string $type, string $theme, string $path): array {
    $items = [];

    $paragraph_templates = [
      'paragraph__card_group',
      'paragraph__card_horizontal',
      'paragraph__card_vertical',
      'paragraph__feature_image',
      'paragraph__icon_card',
      'paragraph__image_card',
      'paragraph__slide',
      'paragraph__slideshow',
      'paragraph__tabcordion',
      'paragraph__text',
    ];

    foreach ($paragraph_templates as $hook) {
      $items[$hook] = [
        'base hook' => 'paragraph',
      ];
    }

    return $items;
  }

}