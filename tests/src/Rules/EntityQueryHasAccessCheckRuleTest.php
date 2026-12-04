<?php

declare(strict_types=1);

namespace mglaman\PHPStanDrupal\Tests\Rules;

use mglaman\PHPStanDrupal\Rules\Drupal\EntityQuery\EntityQueryAccessCheckCollector;
use mglaman\PHPStanDrupal\Rules\Drupal\EntityQuery\EntityQueryHasAccessCheckRule;
use mglaman\PHPStanDrupal\Tests\DrupalRuleTestCase;
use PHPStan\Node\Printer\ExprPrinter;

final class EntityQueryHasAccessCheckRuleTest extends DrupalRuleTestCase
{
    protected function getRule(): \PHPStan\Rules\Rule
    {
        return new EntityQueryHasAccessCheckRule();
    }

    protected function getCollectors(): array
    {
        return [
            new EntityQueryAccessCheckCollector(self::getContainer()->getByType(ExprPrinter::class)),
        ];
    }

    /**
     * @dataProvider cases
     *
     * @param list<array{0: string, 1: int, 2?: string|null}> $errors
     */
    public function test(array $files, array $errors): void
    {
        $this->analyse($files, $errors);
    }

    public static function cases(): \Generator
    {
        yield [
            [__DIR__.'/data/entity-query-access-check-valid.php'],
            [],
        ];

        yield [
            [__DIR__.'/data/entity-query-access-check-invalid.php'],
            [
                [
                    'Relying on entity queries to check access by default is deprecated in drupal:9.2.0 and an error will be thrown from drupal:10.0.0. Call \Drupal\Core\Entity\Query\QueryInterface::accessCheck() with TRUE or FALSE to specify whether access should be checked.',
                    9,
                    'See https://www.drupal.org/node/3201242',
                ],
                [
                    'Relying on entity queries to check access by default is deprecated in drupal:9.2.0 and an error will be thrown from drupal:10.0.0. Call \Drupal\Core\Entity\Query\QueryInterface::accessCheck() with TRUE or FALSE to specify whether access should be checked.',
                    17,
                    'See https://www.drupal.org/node/3201242',
                ],
                [
                    'Relying on entity queries to check access by default is deprecated in drupal:9.2.0 and an error will be thrown from drupal:10.0.0. Call \\Drupal\\Core\\Entity\\Query\\QueryInterface::accessCheck() with TRUE or FALSE to specify whether access should be checked.',
                    24,
                    'See https://www.drupal.org/node/3201242',
                ],
                [
                    'Relying on entity queries to check access by default is deprecated in drupal:9.2.0 and an error will be thrown from drupal:10.0.0. Call \\Drupal\\Core\\Entity\\Query\\QueryInterface::accessCheck() with TRUE or FALSE to specify whether access should be checked.',
                    32,
                    'See https://www.drupal.org/node/3201242',
                ],
            ],
        ];

        yield 'bug-438.php' => [
            [__DIR__ . '/data/bug-438.php'],
            []
        ];
        yield 'bug-396a1.php' => [
            [__DIR__.'/data/bug-396a1.php'],
            [
                [
                    'Relying on entity queries to check access by default is deprecated in drupal:9.2.0 and an error will be thrown from drupal:10.0.0. Call \Drupal\Core\Entity\Query\QueryInterface::accessCheck() with TRUE or FALSE to specify whether access should be checked.',
                    27,
                    'See https://www.drupal.org/node/3201242',
                ]
            ]
        ];

        yield 'bug-396a2.php' => [
            [__DIR__ . '/data/bug-396a2.php'],
            []
        ];
        yield 'bug-396a3.php' => [
            [__DIR__ . '/data/bug-396a3.php'],
            []
        ];
        yield 'bug-396b.php' => [
            [__DIR__ . '/data/bug-396b.php'],
            []
        ];
        yield 'bug-396c.php' => [
            [__DIR__ . '/data/bug-396c.php'],
            []
        ];
        // @todo Try to resolve from typed property.
        /*
        yield 'bug-437.php' => [
            [__DIR__ . '/data/bug-437.php'],
            []
        ];*/
        yield 'bug-474.php' => [
            [__DIR__ . '/data/bug-474.php'],
            [
                [
                    'Relying on entity queries to check access by default is deprecated in drupal:9.2.0 and an error will be thrown from drupal:10.0.0. Call \Drupal\Core\Entity\Query\QueryInterface::accessCheck() with TRUE or FALSE to specify whether access should be checked.',
                    49,
                    'See https://www.drupal.org/node/3201242',
                ],
                [
                    'Relying on entity queries to check access by default is deprecated in drupal:9.2.0 and an error will be thrown from drupal:10.0.0. Call \Drupal\Core\Entity\Query\QueryInterface::accessCheck() with TRUE or FALSE to specify whether access should be checked.',
                    98,
                    'See https://www.drupal.org/node/3201242',
                ],
            ]
        ];
        yield 'bug-475.php' => [
            [__DIR__.'/data/bug-475.php'],
            []
        ];

        yield 'bug-475b.php' => [
            [__DIR__.'/data/bug-475b.php'],
            []
        ];

        yield 'bug-494.php' => [
            [__DIR__.'/data/bug-494.php'],
            [
                [
                    'Relying on entity queries to check access by default is deprecated in drupal:9.2.0 and an error will be thrown from drupal:10.0.0. Call \Drupal\Core\Entity\Query\QueryInterface::accessCheck() with TRUE or FALSE to specify whether access should be checked.',
                    43,
                    'See https://www.drupal.org/node/3201242',
                ],
                [
                    'Relying on entity queries to check access by default is deprecated in drupal:9.2.0 and an error will be thrown from drupal:10.0.0. Call \Drupal\Core\Entity\Query\QueryInterface::accessCheck() with TRUE or FALSE to specify whether access should be checked.',
                    103,
                    'See https://www.drupal.org/node/3201242',
                ],
                [
                    'Relying on entity queries to check access by default is deprecated in drupal:9.2.0 and an error will be thrown from drupal:10.0.0. Call \Drupal\Core\Entity\Query\QueryInterface::accessCheck() with TRUE or FALSE to specify whether access should be checked.',
                    108,
                    'See https://www.drupal.org/node/3201242',
                ],
            ]
        ];

        yield 'bug-496.php' => [
            [__DIR__.'/data/bug-496.php'],
            []
        ];

        yield 'bug-479.php' => [
            [__DIR__.'/data/bug-479.php'],
            []
        ];

        yield 'bug-530.php' => [
            [__DIR__.'/data/bug-530.php'],
            []
        ];

        yield 'bug-x.php' => [
            [__DIR__.'/data/bug-545.php'],
            []
        ];

        yield 'bug-1092.php' => [
            [__DIR__ . '/data/bug-1092.php'],
            [
                [
                    'Relying on entity queries to check access by default is deprecated in drupal:9.2.0 and an error will be thrown from drupal:10.0.0. Call \\Drupal\\Core\\Entity\\Query\\QueryInterface::accessCheck() with TRUE or FALSE to specify whether access should be checked.',
                    21,
                    'See https://www.drupal.org/node/3201242',
                ],
                [
                    'Relying on entity queries to check access by default is deprecated in drupal:9.2.0 and an error will be thrown from drupal:10.0.0. Call \\Drupal\\Core\\Entity\\Query\\QueryInterface::accessCheck() with TRUE or FALSE to specify whether access should be checked.',
                    22,
                    'See https://www.drupal.org/node/3201242',
                ],
                [
                    'Relying on entity queries to check access by default is deprecated in drupal:9.2.0 and an error will be thrown from drupal:10.0.0. Call \\Drupal\\Core\\Entity\\Query\\QueryInterface::accessCheck() with TRUE or FALSE to specify whether access should be checked.',
                    28,
                    'See https://www.drupal.org/node/3201242',
                ],
            ]
        ];

        yield 'bug-613.php' => [
            [__DIR__ . '/data/bug-613.php'],
            [
                [
                    'Relying on entity queries to check access by default is deprecated in drupal:9.2.0 and an error will be thrown from drupal:10.0.0. Call \\Drupal\\Core\\Entity\\Query\\QueryInterface::accessCheck() with TRUE or FALSE to specify whether access should be checked.',
                    45,
                    'See https://www.drupal.org/node/3201242',
                ],
            ]
        ];

    }
}
