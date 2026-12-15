<?php

/**
 * @file
 * Post update functions for the UBC Media Entities module.
 */

use Drupal\user\Entity\Role;

/**
 * Add permission to view private files.
 */
function ubc_media_entities_post_update_grant_private_file_permission(): void {
  $role_object = Role::load('authenticated');
  $role_object?->grantPermission('access private files');
  $role_object?->save();
}