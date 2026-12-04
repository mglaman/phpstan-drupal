<?php declare(strict_types=1);

namespace mglaman\PHPStanDrupal\Rules\Drupal\EntityQuery;

use mglaman\PHPStanDrupal\Type\EntityQuery\ConfigEntityQueryType;
use mglaman\PHPStanDrupal\Type\EntityQuery\EntityQueryExecuteWithoutAccessCheckCountType;
use mglaman\PHPStanDrupal\Type\EntityQuery\EntityQueryExecuteWithoutAccessCheckType;
use mglaman\PHPStanDrupal\Type\EntityQuery\EntityQueryType;
use PhpParser\Node;
use PhpParser\Node\Expr\CallLike;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\NullsafeMethodCall;
use PhpParser\Node\Identifier;
use PHPStan\Analyser\Scope;
use PHPStan\Collectors\Collector;
use PHPStan\Node\Printer\ExprPrinter;

/**
 * Collects accessCheck() calls and execute() calls without accessCheck().
 *
 * AccessCheckTypeSpecifyingExtension marks a query as checked by narrowing
 * its type, but PHPStan does not ask it about calls nested in a function
 * argument or a comparison. EntityQueryHasAccessCheckRule uses this data to
 * drop reports for queries that have an accessCheck() call anywhere in the
 * same function.
 *
 * Each item is [kind, function, query, line]. The query is the printed
 * variable, property or array element the method chain starts from, or NULL
 * when the chain starts from a call like \Drupal::entityQuery('node').
 *
 * @phpstan-type CollectedCall array{'accessCheck'|'execute', string, string|null, int}
 * @implements Collector<MethodCall, CollectedCall>
 */
final class EntityQueryAccessCheckCollector implements Collector
{

    private ExprPrinter $exprPrinter;

    public function __construct(ExprPrinter $exprPrinter)
    {
        $this->exprPrinter = $exprPrinter;
    }

    public function getNodeType(): string
    {
        return MethodCall::class;
    }

    public function processNode(Node $node, Scope $scope): ?array
    {
        if (!$node->name instanceof Identifier) {
            return null;
        }
        $name = $node->name->toLowerString();
        if ($name === 'accesscheck') {
            if (!$scope->getType($node->var) instanceof EntityQueryType) {
                return null;
            }
            $query = $this->findQuery($node, $scope);
            if ($query === null) {
                return null;
            }
            return ['accessCheck', $this->functionKey($scope), $query, $node->getStartLine()];
        }
        if ($name !== 'execute') {
            return null;
        }

        $type = $scope->getType($node);
        if (!$type instanceof EntityQueryExecuteWithoutAccessCheckCountType && !$type instanceof EntityQueryExecuteWithoutAccessCheckType) {
            return null;
        }
        if ($scope->getType($node->var) instanceof ConfigEntityQueryType) {
            return null;
        }
        return ['execute', $this->functionKey($scope), $this->findQuery($node, $scope), $node->getStartLine()];
    }

    /**
     * Finds the query a method chain starts from, like the type specifying
     * extension does.
     */
    private function findQuery(MethodCall $node, Scope $scope): ?string
    {
        $query = $node->var;
        while (($query instanceof MethodCall || $query instanceof NullsafeMethodCall)
            && $scope->getType($query) instanceof EntityQueryType
        ) {
            $query = $query->var;
        }
        if ($query instanceof CallLike) {
            return null;
        }
        return $this->exprPrinter->printExpr($query);
    }

    private function functionKey(Scope $scope): string
    {
        $function = $scope->getFunction();
        if ($function === null) {
            return '';
        }
        $class = $scope->getClassReflection();
        return $class !== null ? $class->getName() . '::' . $function->getName() : $function->getName();
    }
}
