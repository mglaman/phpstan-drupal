<?php declare(strict_types=1);

namespace mglaman\PHPStanDrupal\Reflection;

use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Field\FieldItemListInterface;
use PHPStan\Analyser\OutOfClassScope;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Reflection\ExtendedPropertyReflection;
use PHPStan\Reflection\PropertyReflection;
use PHPStan\TrinaryLogic;
use PHPStan\Type\IntegerType;
use PHPStan\Type\MixedType;
use PHPStan\Type\NullType;
use PHPStan\Type\ObjectType;
use PHPStan\Type\StringType;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;

/**
 * Allows field access via magic methods
 *
 * See \Drupal\Core\Field\FieldItemListInterface::__get and ::__set.
 */
class FieldItemListPropertyReflection implements PropertyReflection
{

    public function __construct(
        private readonly ClassReflection $declaringClass,
        private readonly string $propertyName
    ) {
    }

    public static function canHandleProperty(ClassReflection $classReflection, string $propertyName): bool
    {
        // FieldItemList::__get() delegates to the first item, so any property
        // on the underlying FieldItem is potentially valid.
        return true;
    }

    public function getReadableType(): Type
    {
        $itemProperty = $this->getItemProperty();
        if ($itemProperty !== null) {
            // FieldItemList::__get() returns NULL when the list is empty.
            return TypeCombinator::addNull($itemProperty->getReadableType());
        }
        return $this->getFallbackType();
    }

    public function getWritableType(): Type
    {
        $itemProperty = $this->getItemProperty();
        if ($itemProperty !== null) {
            return $itemProperty->getWritableType();
        }
        return $this->getFallbackType();
    }

    /**
     * Returns the property of the list's item type, when the item type is known.
     *
     * FieldItemList::__get() and ::__set() delegate to the first item.
     */
    private function getItemProperty(): ?ExtendedPropertyReflection
    {
        $itemType = $this->declaringClass
            ->getAncestorWithClassName(FieldItemListInterface::class)
            ?->getActiveTemplateTypeMap()
            ->getType('T');
        if ($itemType === null || !$itemType->hasInstanceProperty($this->propertyName)->yes()) {
            return null;
        }
        return $itemType->getInstanceProperty($this->propertyName, new OutOfClassScope());
    }

    /**
     * Returns the type of a property when the item type is unknown.
     */
    private function getFallbackType(): Type
    {
        if ($this->propertyName === 'entity') {
            return TypeCombinator::addNull(new ObjectType(EntityInterface::class));
        }
        if ($this->propertyName === 'target_id') {
            // Entity IDs are integers or strings.
            return TypeCombinator::union(new IntegerType(), new StringType(), new NullType());
        }
        // Other properties depend on the field type.
        return new MixedType();
    }

    public function canChangeTypeAfterAssignment(): bool
    {
        return true;
    }

    public function getDeclaringClass(): ClassReflection
    {
        return $this->declaringClass;
    }

    public function isStatic(): bool
    {
        return false;
    }

    public function isPrivate(): bool
    {
        return false;
    }

    public function isPublic(): bool
    {
        return true;
    }

    public function isReadable(): bool
    {
        return true;
    }

    public function isWritable(): bool
    {
        return true;
    }

    public function getDocComment(): ?string
    {
        return null;
    }

    public function isDeprecated(): TrinaryLogic
    {
        return TrinaryLogic::createNo();
    }

    public function getDeprecatedDescription(): ?string
    {
        return null;
    }

    public function isInternal(): TrinaryLogic
    {
        return TrinaryLogic::createNo();
    }
}
