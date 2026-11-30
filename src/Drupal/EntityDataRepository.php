<?php declare(strict_types=1);

namespace mglaman\PHPStanDrupal\Drupal;

use Drupal\Core\Config\Entity\ConfigEntityInterface;
use Drupal\Core\Entity\ContentEntityInterface;
use PHPStan\Type\ObjectType;
use PHPStan\Type\Type;
use function count;

final class EntityDataRepository
{
    /**
     * @var array<string, EntityData>
     */
    private array $entityData = [];

    public function __construct(array $entityMapping)
    {
        foreach ($entityMapping as $entityTypeId => $entityData) {
            $this->entityData[$entityTypeId] = new EntityData(
                $entityTypeId,
                $entityData
            );
        }
    }

    /**
     * @return list<string>
     */
    public function getAllEntityTypeIds(): array
    {
        return array_keys($this->entityData);
    }

    public function get(string $entityTypeId): EntityData
    {
        // Do not store the stub for an unknown ID: getAllEntityTypeIds() would
        // then report it as known, and whether a later file accepts it as an
        // entity-type-id would depend on analysis order.
        return $this->entityData[$entityTypeId] ?? new EntityData($entityTypeId, []);
    }

    /**
     * Returns the entity class that a storage type loads.
     *
     * Entity types whose class isn't in the codebase are skipped. When the
     * storage of one mapped entity type matches, returns its class.
     * A broad storage interface, such as RevisionableStorageInterface, matches
     * the storage of several entity types. Then this returns
     * ContentEntityInterface or ConfigEntityInterface when every match is that
     * kind of entity, and NULL otherwise.
     */
    public function resolveClassTypeFromStorage(Type $callerType): ?ObjectType
    {
        $classTypes = [];
        foreach ($this->entityData as $entityData) {
            $storageType = $entityData->getStorageType();
            if ($storageType === null || !$callerType->isSuperTypeOf($storageType)->yes()) {
                continue;
            }
            $classType = $entityData->getClassType();
            if ($classType === null) {
                return null;
            }
            // The default entity mapping includes contrib entity types, such
            // as search_api_task. When the class isn't in the codebase, the
            // storage can't load that entity type.
            if ($classType->getClassReflection() === null) {
                continue;
            }
            $classTypes[] = $classType;
        }
        if ($classTypes === []) {
            return null;
        }
        if (count($classTypes) === 1) {
            return $classTypes[0];
        }
        foreach ([ContentEntityInterface::class, ConfigEntityInterface::class] as $baseInterface) {
            $baseType = new ObjectType($baseInterface);
            foreach ($classTypes as $classType) {
                if (!$baseType->isSuperTypeOf($classType)->yes()) {
                    continue 2;
                }
            }
            return $baseType;
        }
        return null;
    }
}
