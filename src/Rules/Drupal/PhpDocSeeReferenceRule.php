<?php declare(strict_types=1);

namespace mglaman\PHPStanDrupal\Rules\Drupal;

use PhpParser\Comment\Doc;
use PhpParser\Node;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Node\VirtualNode;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use function in_array;
use function ltrim;
use function preg_match;
use function preg_match_all;
use function rtrim;
use function sprintf;
use function str_contains;
use function str_starts_with;
use function strtolower;
use function substr_count;
use const PREG_OFFSET_CAPTURE;
use const PREG_SET_ORDER;

/**
 * Reports @see tags that reference a class, method or function that doesn't exist.
 *
 * Only targets that name code are checked: a fully qualified class, a
 * fully qualified class with a method or constant, self::, static:: or
 * parent:: with a method, and a function. URLs, file names, templates,
 * service IDs and prose are skipped, and so are hook_*() references, which
 * point at functions in .api.php files.
 *
 * @implements Rule<Node\Stmt>
 */
final class PhpDocSeeReferenceRule implements Rule
{

    public function __construct(
        private readonly ReflectionProvider $reflectionProvider,
    ) {
    }

    public function getNodeType(): string
    {
        return Node\Stmt::class;
    }

    public function processNode(Node $node, Scope $scope): array
    {
        // PHPStan's virtual nodes, such as InClassNode, repeat the comments
        // of the statement they wrap.
        if ($node instanceof VirtualNode) {
            return [];
        }

        $errors = [];
        foreach ($node->getComments() as $comment) {
            if (!$comment instanceof Doc) {
                continue;
            }
            $text = $comment->getText();
            if (!str_contains($text, '@see')) {
                continue;
            }
            preg_match_all('/@see\s+(\S+)/', $text, $matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);
            foreach ($matches as $match) {
                $line = $comment->getStartLine() + substr_count($text, "\n", 0, $match[0][1]);
                $error = $this->checkTarget(rtrim($match[1][0], '.,;:'), $node, $scope);
                if ($error !== null) {
                    $errors[] = $error->line($line)->build();
                }
            }
        }
        return $errors;
    }

    /**
     * @return RuleErrorBuilder<IdentifierRuleError>|null
     */
    private function checkTarget(string $target, Node\Stmt $node, Scope $scope): ?RuleErrorBuilder
    {
        // \Drupal\foo\Bar::baz(), \Drupal\foo\Bar::BAZ, self::baz() and the
        // like.
        if (preg_match('/^(\\\\[\w\\\\]+|self|static|parent)::(\w+)(\(\))?$/', $target, $parts) === 1) {
            $classReflection = $this->resolveClass($parts[1], $node, $scope);
            if ($classReflection === null) {
                return $parts[1][0] === '\\' ? $this->classNotFound($parts[1]) : null;
            }
            return $this->checkMember($target, $classReflection, $parts[2], isset($parts[3]));
        }

        // \Drupal\foo\Bar, \foo() or \foo.
        if (preg_match('/^(\\\\[\w\\\\]+)(\(\))?$/', $target, $parts) === 1) {
            $name = ltrim($parts[1], '\\');
            if (str_starts_with($name, 'hook_')) {
                return null;
            }
            if (isset($parts[2])) {
                return $this->checkFunction(new Name\FullyQualified($name), $node, $scope, false);
            }
            // A function is sometimes written without its parentheses.
            if ($this->reflectionProvider->hasClass($name) || $this->reflectionProvider->hasFunction(new Name\FullyQualified($name), null)) {
                return null;
            }
            return $this->classNotFound($parts[1]);
        }

        // foo(), which names a function or, written without a class, a
        // method.
        if (preg_match('/^(\w+)\(\)$/', $target, $parts) === 1) {
            if (str_starts_with($parts[1], 'hook_')) {
                return null;
            }
            return $this->checkFunction(new Name($parts[1]), $node, $scope, true);
        }

        return null;
    }

    private function resolveClass(string $name, Node\Stmt $node, Scope $scope): ?ClassReflection
    {
        if (in_array(strtolower($name), ['self', 'static', 'parent'], true)) {
            $classReflection = $this->getCurrentClass($node, $scope);
            if ($classReflection === null) {
                return null;
            }
            return strtolower($name) === 'parent' ? $classReflection->getParentClass() : $classReflection;
        }
        $className = ltrim($name, '\\');
        if (!$this->reflectionProvider->hasClass($className)) {
            return null;
        }
        return $this->reflectionProvider->getClass($className);
    }

    private function getCurrentClass(Node\Stmt $node, Scope $scope): ?ClassReflection
    {
        // The scope of a class statement is still outside the class.
        if ($node instanceof Node\Stmt\ClassLike && $node->namespacedName !== null) {
            $className = $node->namespacedName->toString();
            return $this->reflectionProvider->hasClass($className) ? $this->reflectionProvider->getClass($className) : null;
        }
        return $scope->isInClass() ? $scope->getClassReflection() : null;
    }

    /**
     * @return RuleErrorBuilder<IdentifierRuleError>|null
     */
    private function checkMember(string $target, ClassReflection $classReflection, string $member, bool $isMethod): ?RuleErrorBuilder
    {
        if ($classReflection->hasMethod($member)) {
            return null;
        }
        if ($isMethod) {
            return RuleErrorBuilder::message(sprintf('PHPDoc tag @see references unknown method %s.', $target))
                ->identifier('phpDocSee.methodNotFound');
        }
        if ($classReflection->hasConstant($member)) {
            return null;
        }
        return RuleErrorBuilder::message(sprintf('PHPDoc tag @see references unknown constant or method %s.', $target))
            ->identifier('phpDocSee.memberNotFound');
    }

    /**
     * @return RuleErrorBuilder<IdentifierRuleError>|null
     */
    private function checkFunction(Name $function, Node\Stmt $node, Scope $scope, bool $mayBeMethod): ?RuleErrorBuilder
    {
        if ($this->reflectionProvider->hasFunction($function, $scope)) {
            return null;
        }
        $functionName = $function->toString();
        if ($mayBeMethod) {
            $classReflection = $this->getCurrentClass($node, $scope);
            if ($classReflection !== null && $classReflection->hasMethod($functionName)) {
                return RuleErrorBuilder::message(sprintf('PHPDoc tag @see references %s() without a class.', $functionName))
                    ->tip(sprintf('Use self::%s() to reference the method on this class.', $functionName))
                    ->identifier('phpDocSee.methodWithoutClass');
            }
        }
        return RuleErrorBuilder::message(sprintf('PHPDoc tag @see references unknown function %s().', $functionName))
            ->identifier('phpDocSee.functionNotFound');
    }

    /**
     * @return RuleErrorBuilder<IdentifierRuleError>
     */
    private function classNotFound(string $className): RuleErrorBuilder
    {
        return RuleErrorBuilder::message(sprintf('PHPDoc tag @see references unknown class %s.', $className))
            ->identifier('phpDocSee.classNotFound');
    }
}
