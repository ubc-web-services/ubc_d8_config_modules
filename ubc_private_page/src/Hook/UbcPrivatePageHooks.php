<?php

declare(strict_types=1);

namespace Drupal\ubc_private_page\Hook;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Access\AccessResultInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Session\AccountInterface;
use Drupal\node\NodeInterface;

/**
 * Hook implementations for the UBC Private Page module.
 */
class UbcPrivatePageHooks {

  /**
   * Implements hook_ENTITY_TYPE_access() for node entities.
   */
  #[Hook('node_access')]
  public function nodeAccess(NodeInterface $node, string $operation, AccountInterface $account): AccessResultInterface {
    // Checks for private node type when viewing node.
    if ($operation === 'view' && $node->bundle() === 'private_page') {
      if ($account->hasPermission('view private pages')) {
        return AccessResult::allowed();
      }
      return AccessResult::forbidden();
    }
    return AccessResult::neutral();
  }

}