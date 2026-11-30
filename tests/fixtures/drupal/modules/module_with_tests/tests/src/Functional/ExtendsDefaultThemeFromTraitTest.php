<?php

namespace Drupal\Tests\module_with_tests\Functional;

class ExtendsDefaultThemeFromTraitTest extends DefaultThemeFromTraitTest {

    public function testBar() {
        $this->drupalGet('/');
    }

}
