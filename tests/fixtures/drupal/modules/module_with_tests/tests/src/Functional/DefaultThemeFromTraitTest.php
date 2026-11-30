<?php

namespace Drupal\Tests\module_with_tests\Functional;

use Drupal\Tests\BrowserTestBase;
use Drupal\Tests\module_with_tests\Traits\DefaultThemeTrait;

class DefaultThemeFromTraitTest extends BrowserTestBase {

    use DefaultThemeTrait;

    public function testFoo() {
        $this->drupalGet('/');
    }

}
