<?php declare(strict_types=1);

namespace mglaman\PHPStanDrupal\Tests\Rules;

use Drupal;
use mglaman\PHPStanDrupal\Rules\Drupal\EntityListBuilderOperationsCacheabilityRule;
use mglaman\PHPStanDrupal\Tests\DrupalRuleTestCase;
use function version_compare;

final class EntityListBuilderOperationsCacheabilityRuleTest extends DrupalRuleTestCase
{

    private const EXPECTED_ERRORS = [
        [
            'Method MissingCacheabilityGetOperations::getOperations() is missing the CacheableMetadata parameter added in Drupal 11.3. Update the signature to: getOperations(\Drupal\Core\Entity\EntityInterface $entity, ?\Drupal\Core\Cache\CacheableMetadata $cacheability = NULL).',
            10,
            'See https://www.drupal.org/node/3533080',
        ],
        [
            'Method MissingCacheabilityGetDefaultOperations::getDefaultOperations() is missing the CacheableMetadata parameter added in Drupal 11.3. Update the signature to: getDefaultOperations(\Drupal\Core\Entity\EntityInterface $entity, ?\Drupal\Core\Cache\CacheableMetadata $cacheability = NULL).',
            19,
            'See https://www.drupal.org/node/3533080',
        ],
        [
            'Method MissingCacheabilityBoth::getOperations() is missing the CacheableMetadata parameter added in Drupal 11.3. Update the signature to: getOperations(\Drupal\Core\Entity\EntityInterface $entity, ?\Drupal\Core\Cache\CacheableMetadata $cacheability = NULL).',
            28,
            'See https://www.drupal.org/node/3533080',
        ],
        [
            'Method MissingCacheabilityBoth::getDefaultOperations() is missing the CacheableMetadata parameter added in Drupal 11.3. Update the signature to: getDefaultOperations(\Drupal\Core\Entity\EntityInterface $entity, ?\Drupal\Core\Cache\CacheableMetadata $cacheability = NULL).',
            33,
            'See https://www.drupal.org/node/3533080',
        ],
    ];

    private string $drupalVersion = Drupal::VERSION;

    protected function getRule(): \PHPStan\Rules\Rule
    {
        return new EntityListBuilderOperationsCacheabilityRule($this->drupalVersion);
    }

    public function testRule(): void
    {
        $isApplicableVersion = version_compare(Drupal::VERSION, '11.3', '>=') && version_compare(Drupal::VERSION, '12.0-dev', '<');
        $this->analyse(
            [__DIR__ . '/data/entity-list-builder-operations-cacheability.php'],
            $isApplicableVersion ? self::EXPECTED_ERRORS : []
        );
    }

    /**
     * @dataProvider versions
     */
    public function testVersionGate(string $drupalVersion, bool $isApplicableVersion): void
    {
        $this->drupalVersion = $drupalVersion;
        $this->analyse(
            [__DIR__ . '/data/entity-list-builder-operations-cacheability.php'],
            $isApplicableVersion ? self::EXPECTED_ERRORS : []
        );
    }

    public static function versions(): \Generator
    {
        yield ['11.2.0', false];
        yield ['11.3.0', true];
        yield ['11.4-dev', true];
        yield ['11.4.12', true];
        yield ['12.0-dev', false];
        yield ['12.0.0-alpha1', false];
        yield ['12.0.0', false];
        yield ['12.1-dev', false];
    }

}
