<?php

namespace DrupalContainerParameterOptions;

use Symfony\Component\DependencyInjection\ContainerInterface;
use function PHPStan\Testing\assertType;

function test(ContainerInterface $container): void {
    // options.services.yml has no services: key, only parameters.
    assertType('bool', $container->getParameter('options.skip_procedural_hook_scan'));
}
