<?php

namespace DrupalEntityStorageRevisionUnchanged;

use function PHPStan\Testing\assertType;

// RevisionableStorageInterface::loadRevisionUnchanged() was added in Drupal 11.3.
$nodeStorage = \Drupal::entityTypeManager()->getStorage('node');
assertType('Drupal\node\Entity\Node|null', $nodeStorage->loadRevisionUnchanged(42));
assertType('Drupal\node\Entity\Node|null', \Drupal::entityTypeManager()->getStorage('node')->loadRevisionUnchanged(42));

$termStorage = \Drupal::entityTypeManager()->getStorage('taxonomy_term');
assertType('Drupal\taxonomy\Entity\Term|null', $termStorage->loadRevisionUnchanged(42));

$userStorage = \Drupal::entityTypeManager()->getStorage('user');
assertType('Drupal\user\Entity\User|null', $userStorage->loadRevisionUnchanged(42));

// A storage typed as RevisionableStorageInterface could hold any revisionable
// entity type. Every mapped one is a content entity.
/** @var \Drupal\Core\Entity\RevisionableStorageInterface $revisionableStorage */
$revisionableStorage = \Drupal::entityTypeManager()->getStorage('node');
assertType('Drupal\Core\Entity\ContentEntityInterface|null', $revisionableStorage->loadRevisionUnchanged(42));

// Only node's storage implements NodeStorageInterface.
function nodeStorageInterface(\Drupal\node\NodeStorageInterface $nodeStorage): void {
    assertType('Drupal\node\Entity\Node|null', $nodeStorage->loadRevisionUnchanged(42));
}
