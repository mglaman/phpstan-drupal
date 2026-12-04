<?php

declare(strict_types=1);

namespace mglaman\PHPStanDrupal\Rules\Drupal\EntityQuery;

use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\CollectedDataNode;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Reports entity queries executed without accessCheck().
 *
 * A query is not reported when the same function calls accessCheck() on it,
 * even in a place the type specifying extension doesn't see, such as a
 * function argument or a comparison. The order of the calls is ignored.
 *
 * @implements Rule<CollectedDataNode>
 */
final class EntityQueryHasAccessCheckRule implements Rule
{
    public function getNodeType(): string
    {
        return CollectedDataNode::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        $errors = [];
        foreach ($node->get(EntityQueryAccessCheckCollector::class) as $file => $calls) {
            $checked = [];
            foreach ($calls as [$kind, $function, $query]) {
                if ($kind === 'accessCheck') {
                    $checked[$function][$query] = true;
                }
            }
            foreach ($calls as [$kind, $function, $query, $line]) {
                if ($kind !== 'execute' || ($query !== null && isset($checked[$function][$query]))) {
                    continue;
                }
                $errors[] = RuleErrorBuilder::message(
                    'Relying on entity queries to check access by default is deprecated in drupal:9.2.0 and an error will be thrown from drupal:10.0.0. Call \Drupal\Core\Entity\Query\QueryInterface::accessCheck() with TRUE or FALSE to specify whether access should be checked.'
                )->tip('See https://www.drupal.org/node/3201242')
                ->identifier('entityQueryHasAccessCheck.noAccessCheck')
                ->file($file)
                ->line($line)
                ->build();
            }
        }
        return $errors;
    }
}
