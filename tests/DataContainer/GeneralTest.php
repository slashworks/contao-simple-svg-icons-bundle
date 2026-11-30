<?php

declare(strict_types=1);

/*
 * This file is part of Contao Simple SVG Icons Bundle.
 *
 * (c) slashworks
 *
 * @license LGPL-3.0-or-later
 */

namespace Slashworks\ContaoSimpleSvgIconsBundle\Tests\DataContainer;

use PHPUnit\Framework\TestCase;
use Slashworks\ContaoSimpleSvgIconsBundle\DataContainer\General;
use Slashworks\ContaoSimpleSvgIconsBundle\Svg\SvgSpriteRepository;

class GeneralTest extends TestCase
{
    public function testReturnsTheSymbolIdsAsOptions(): void
    {
        $repository = $this->createStub(SvgSpriteRepository::class);
        $repository
            ->method('getAllSymbolIds')
            ->willReturn(['a', 'b'])
        ;

        $this->assertSame(['a' => 'a', 'b' => 'b'], (new General($repository))->getIcons());
    }
}
