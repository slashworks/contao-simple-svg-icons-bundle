<?php

declare(strict_types=1);

/*
 * This file is part of Contao Simple SVG Icons Bundle.
 *
 * (c) slashworks
 *
 * @license LGPL-3.0-or-later
 */

namespace Slashworks\ContaoSimpleSvgIconsBundle\Tests;

use Contao\CoreBundle\Framework\Adapter;
use Contao\CoreBundle\Framework\ContaoFramework;
use PHPUnit\Framework\MockObject\Stub;

trait FrameworkMockTrait
{
    /**
     * @param array<class-string, array<string, \Closure>> $adapters
     */
    private function mockFramework(array $adapters): ContaoFramework&Stub
    {
        $framework = $this->createStub(ContaoFramework::class);
        $framework
            ->method('getAdapter')
            ->willReturnCallback(static fn (string $class): Adapter => new AdapterStub($class, $adapters[$class] ?? []))
        ;

        return $framework;
    }
}
