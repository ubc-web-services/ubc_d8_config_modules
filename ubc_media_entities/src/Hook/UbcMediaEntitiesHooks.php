<?php

declare(strict_types=1);

namespace Drupal\ubc_media_entities\Hook;

use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Session\AccountProxyInterface;
use Drupal\Core\StreamWrapper\StreamWrapperManager;
use Drupal\ubc_media_entities\MediaAccessControlHandler;

/**
 * Hook implementations for the UBC Media Entities module.
 */
class UbcMediaEntitiesHooks {

  public function __construct(
    protected AccountProxyInterface $currentUser,
  ) {}

  /**
   * Implements hook_file_download().
   *
   * See https://www.chapterthree.com/blog/drupal-8-9-media-entities-private-files-and-broken-access-control.
   */
  #[Hook('file_download')]
  public function fileDownload(string $uri): int|null {
    // Check if the file is coming from the private stream wrapper.
    if (StreamWrapperManager::getScheme($uri) === 'private') {

      // 1: Block anonymous users.
      if ($this->currentUser->isAnonymous()) {
        return -1;
      }

      // 2: The user does not have the permission "access private files".
      if (!$this->currentUser->hasPermission('access private files')) {
        return -1;
      }
    }
    return NULL;
  }

  /**
   * Implements hook_entity_type_alter().
   *
   * @param \Drupal\Core\Entity\EntityTypeInterface[] $entity_types
   *   The entity type definitions, keyed by entity type ID.
   */
  #[Hook('entity_type_alter')]
  public function entityTypeAlter(array &$entity_types): void {
    if (isset($entity_types['media'])) {
      $entity_types['media']->setHandlerClass('access', MediaAccessControlHandler::class);
    }
  }

}