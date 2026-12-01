<?php

namespace DrupalEntity;

use Drupal\Core\Field\EntityReferenceFieldItemList;
use Drupal\Core\Field\FieldItemList;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\Plugin\Field\FieldType\EntityReferenceItem;
use Drupal\Core\Field\Plugin\Field\FieldType\IntegerItem;
use Drupal\Core\Field\Plugin\Field\FieldType\StringItem;
use Drupal\node\Entity\Node;
use Drupal\phpstan_fixtures\Entity\ReflectionEntityTest;
use function PHPStan\Testing\assertType;

$node = Node::create(['type' => 'page']);
assertType('Drupal\Core\Field\FieldItemListInterface', $node->uid);

// Assigning to a field sets its value; the property is still the field.
$node->title = 'foo';
assertType('Drupal\Core\Field\FieldItemListInterface', $node->title);
$node->field_tags = [1, 2];
assertType('Drupal\Core\Field\FieldItemListInterface', $node->field_tags);

$entity = ReflectionEntityTest::create();
assertType('Drupal\Core\Field\EntityReferenceFieldItemListInterface', $entity->user_id);
assertType('Drupal\Core\Field\EntityReferenceFieldItemListInterface<Drupal\entity_test\Entity\EntityTest>', $entity->related);
// Value of array is derived from 'related' generic.
assertType('array<int, Drupal\entity_test\Entity\EntityTest>', $entity->related->referencedEntities());

// FieldItemList magic property delegation via __get.
/** @var FieldItemList $fieldItemList */
// Without a known item type, entity and target_id use the entity reference
// types, and other properties are mixed.
assertType('Drupal\Core\Entity\EntityInterface|null', $fieldItemList->entity);
assertType('int|string|null', $fieldItemList->target_id);
assertType('mixed', $fieldItemList->value);
// Previously unsupported properties now return mixed via extension (not null).
assertType('mixed', $fieldItemList->format);
assertType('mixed', $fieldItemList->processed);
assertType('mixed', $fieldItemList->uri);

// With a known item type, properties come from the first item, or NULL when
// the list is empty.
/** @var FieldItemListInterface<IntegerItem> $integerList */
assertType('int|null', $integerList->value);
/** @var FieldItemListInterface<StringItem> $stringList */
assertType('string|null', $stringList->value);
/** @var FieldItemListInterface<EntityReferenceItem<Node>> $nodeReferenceList */
assertType('int|string|null', $nodeReferenceList->target_id);
assertType('Drupal\node\Entity\Node|null', $nodeReferenceList->entity);
// Properties the item type doesn't declare are mixed.
assertType('mixed', $integerList->format);

// Stub-declared @property types are not overridden by the extension.
// EntityReferenceFieldItemListInterface declares target_id and entity via @property.
/** @var EntityReferenceFieldItemList $refList */
assertType('int|string|null', $refList->target_id);
assertType('Drupal\Core\Entity\EntityInterface|null', $refList->entity);

// A value typed as the interface itself gets the same magic field access as
// a concrete entity class.
function contentEntityInterfaceField(\Drupal\Core\Entity\ContentEntityInterface $entity): void
{
    assertType('Drupal\Core\Field\FieldItemListInterface', $entity->field_myfield);
    assertType('Drupal\Core\Entity\ContentEntityInterface', $entity->original);
}

// Interfaces extending ContentEntityInterface keep their own @property tags
// and still get magic field access.
function nodeInterfaceField(\Drupal\node\NodeInterface $node): void
{
    assertType('Drupal\Core\Field\FieldItemListInterface', $node->field_myfield);
}
