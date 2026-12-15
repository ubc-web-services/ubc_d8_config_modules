<?php

declare(strict_types=1);

namespace Drupal\ubc_content_items\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;

/**
 * Hook implementations for the UBC Content Items module.
 */
class UbcContentItemsHooks {

  use StringTranslationTrait;

  /**
   * Implements hook_help().
   */
  #[Hook('help')]
  public function help(string $route_name, RouteMatchInterface $route_match): ?string {
    switch ($route_name) {
      // Main module help for the ubc_content_items module.
      case 'help.page.ubc_content_items':
        $output = '';
        $output .= '<h3>' . $this->t('About') . '</h3>';
        $output .= '<p>' . $this->t('A module to provide custom content entities.') . '</p>';
        return $output;

      default:
        return NULL;
    }
  }

  /**
   * Implements hook_theme().
   */
  #[Hook('theme')]
  public function theme(array $existing, string $type, string $theme, string $path): array {
    $items = [];
    $items['content_item_entity'] = [
      'render element' => 'elements',
      'file' => 'content_item_entity.page.inc',
      'template' => 'content_item_entity',
    ];
    $items['content_item_entity_content_add_list'] = [
      'render element' => 'content',
      'variables' => ['content' => NULL],
      'file' => 'content_item_entity.page.inc',
    ];
    return $items;
  }

  /**
   * Implements hook_theme_suggestions_HOOK().
   *
   * @param array<string, mixed> $variables
   *   The theme variables.
   *
   * @return string[]
   *   The template suggestions.
   */
  #[Hook('theme_suggestions_content_item_entity')]
  public function themeSuggestionsContentItemEntity(array $variables): array {
    $suggestions = [];
    $entity = $variables['elements']['#content_item_entity'];
    $sanitized_view_mode = strtr($variables['elements']['#view_mode'], '.', '_');

    $suggestions[] = 'content_item_entity__' . $sanitized_view_mode;
    $suggestions[] = 'content_item_entity__' . $entity->bundle();
    $suggestions[] = 'content_item_entity__' . $entity->bundle() . '__' . $sanitized_view_mode;
    $suggestions[] = 'content_item_entity__' . $entity->id();
    $suggestions[] = 'content_item_entity__' . $entity->id() . '__' . $sanitized_view_mode;
    return $suggestions;
  }

}