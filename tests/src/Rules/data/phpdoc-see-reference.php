<?php

/**
 * @file
 * Fixture for PhpDocSeeReferenceRule.
 *
 * @see \PhpDocSeeReference\MissingFromFileDocblock
 */

namespace PhpDocSeeReference;

/**
 * Valid references.
 *
 * @see \Drupal\Core\Cache\Cache
 * @see \Drupal\Core\Cache\Cache::invalidateTags()
 * @see \Drupal\Core\Cache\CacheBackendInterface::CACHE_PERMANENT
 * @see \Drupal\Core\Cache\Cache::invalidateTags
 * @see \Drupal\node\Entity\Node::load()
 * @see \Psr\Log\LoggerInterface::error()
 * @see \DateTime::createFromFormat()
 * @see node_type_get_names()
 * @see phpstan_fixtures_MissingReturnRule()
 * @see strlen()
 * @see \strlen()
 * @see \drupal_flush_all_caches
 * @see \hook_requirements()
 * @see self::valid()
 * @see static::valid().
 * @see hook_entity_presave()
 * @see https://www.drupal.org/node/3092199
 * @see node.html.twig
 * @see core.services.yml
 * @see Cache::invalidateTags()
 * @see \Drupal\Core\Cache\Cache::invalidateTags(), for more.
 */
class Valid {

    public function valid(): void {}

}

/**
 * Broken references on a class.
 *
 * @see \Drupal\Core\Render\ElementInterface
 * @see \Drupal\Core\Cache\Cache::invalidateAll()
 * @see \Drupal\Core\Cache\Cache::NOT_A_CONSTANT
 * @see system_page_attachments_missing()
 * @see \missing_global_function()
 * @see self::missing()
 */
class Broken extends Valid {

    /**
     * @see parent::valid()
     * @see parent::missing()
     */
    const FOO = 1;

    /**
     * @see self::helper()
     * @see \Drupal\Core\Cache\Cache::missing()
     */
    public int $bar = 1;

    /**
     * @see helper()
     */
    public function method(): void {
        /** @see \PhpDocSeeReference\MissingInline */
        $a = 1;
    }

    public function helper(): void {}

    /**
     * Trailing docblock. @see \PhpDocSeeReference\MissingTrailing
     */
}

/**
 * @see \PhpDocSeeReference\MissingFromFunction
 * @see self::method()
 */
function function_with_docblock(): void {}
