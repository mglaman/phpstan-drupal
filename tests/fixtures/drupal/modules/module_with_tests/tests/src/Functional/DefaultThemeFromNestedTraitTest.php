<?php

namespace Drupal\Tests\module_with_tests\Functional;

use Drupal\Tests\BrowserTestBase;
use Drupal\Tests\module_with_tests\Traits\NestedDefaultThemeTrait;

class DefaultThemeFromNestedTraitTest extends BrowserTestBase {

    use NestedDefaultThemeTrait;

    public function testFoo() {
        $this->drupalGet('/');
    }

}
