<?php declare(strict_types=1);

namespace mglaman\PHPStanDrupal\Tests\Rules;

use mglaman\PHPStanDrupal\Rules\Drupal\PhpDocSeeReferenceRule;
use mglaman\PHPStanDrupal\Tests\DrupalRuleTestCase;
use PHPStan\Rules\Rule;

/**
 * @extends DrupalRuleTestCase<PhpDocSeeReferenceRule>
 */
final class PhpDocSeeReferenceRuleTest extends DrupalRuleTestCase
{

    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(PhpDocSeeReferenceRule::class);
    }

    public function testRule(): void
    {
        $this->analyse([__DIR__ . '/data/phpdoc-see-reference.php'], [
            [
                'PHPDoc tag @see references unknown class \PhpDocSeeReference\MissingFromFileDocblock.',
                7,
            ],
            [
                'PHPDoc tag @see references unknown class \Drupal\Core\Render\ElementInterface.',
                46,
            ],
            [
                'PHPDoc tag @see references unknown method \Drupal\Core\Cache\Cache::invalidateAll().',
                47,
            ],
            [
                'PHPDoc tag @see references unknown constant or method \Drupal\Core\Cache\Cache::NOT_A_CONSTANT.',
                48,
            ],
            [
                'PHPDoc tag @see references unknown function system_page_attachments_missing().',
                49,
            ],
            [
                'PHPDoc tag @see references unknown function missing_global_function().',
                50,
            ],
            [
                'PHPDoc tag @see references unknown method self::missing().',
                51,
            ],
            [
                'PHPDoc tag @see references unknown method parent::missing().',
                57,
            ],
            [
                'PHPDoc tag @see references unknown method \Drupal\Core\Cache\Cache::missing().',
                63,
            ],
            [
                'PHPDoc tag @see references helper() without a class.',
                68,
                'Use self::helper() to reference the method on this class.',
            ],
            [
                'PHPDoc tag @see references unknown class \PhpDocSeeReference\MissingInline.',
                71,
            ],
            [
                'PHPDoc tag @see references unknown class \PhpDocSeeReference\MissingTrailing.',
                78,
            ],
            [
                'PHPDoc tag @see references unknown class \PhpDocSeeReference\MissingFromFunction.',
                83,
            ],
        ]);
    }

}
