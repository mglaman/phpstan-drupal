<?php

declare(strict_types=1);

namespace mglaman\PHPStanDrupal\Tests\Type;

use mglaman\PHPStanDrupal\Tests\AdditionalConfigFilesTrait;
use PHPStan\Testing\TypeInferenceTestCase;

final class DrupalContainerDynamicReturnTypeTest extends TypeInferenceTestCase
{
    use AdditionalConfigFilesTrait;

    public static function dataFileAsserts(): iterable
    {
        yield from self::gatherAssertTypes(__DIR__ . '/data/container.php');
        yield from self::gatherAssertTypes(__DIR__ . '/data/drupal-service-static.php');
        yield from self::gatherAssertTypes(__DIR__ . '/data/drupal-class-resolver.php');
        yield from self::gatherAssertTypes(__DIR__ . '/data/bug-563.php');
        yield from self::gatherAssertTypes(__DIR__ . '/data/bug-1012.php');
        yield from self::gatherAssertTypes(__DIR__ . '/data/container-optional.php');
        yield from self::gatherAssertTypes(__DIR__ . '/data/synthetic.php');
        yield from self::gatherAssertTypes(__DIR__ . '/data/container-parameter.php');
        // Drupal 11.2 added options.skip_procedural_hook_scan.
        if (version_compare(\Drupal::VERSION, '11.2', '>=')) {
            yield from self::gatherAssertTypes(__DIR__ . '/data/container-parameter-options.php');
        }
    }

    /**
     * @dataProvider dataFileAsserts
     * @param string $assertType
     * @param string $file
     * @param mixed ...$args
     */
    public function testFileAsserts(
        string $assertType,
        string $file,
        ...$args
    ): void
    {
        $this->assertFileAsserts($assertType, $file, ...$args);
    }
}
