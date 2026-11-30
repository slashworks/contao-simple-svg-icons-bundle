<?php

declare(strict_types=1);

/*
 * This file is part of Contao Simple SVG Icons Bundle.
 *
 * (c) slashworks
 *
 * @license LGPL-3.0-or-later
 */

namespace Slashworks\ContaoSimpleSvgIconsBundle\Tests\Svg;

use PHPUnit\Framework\TestCase;
use Slashworks\ContaoSimpleSvgIconsBundle\Svg\SpriteIconRenderer;
use Slashworks\ContaoSimpleSvgIconsBundle\Svg\SvgParameters;
use Slashworks\ContaoSimpleSvgIconsBundle\Svg\SvgSpriteRepository;

class SpriteIconRendererTest extends TestCase
{
    public function testRendersADecorativeIcon(): void
    {
        $this->assertSame(
            '<svg class="svg-icon icon-dot" viewBox="0 0 10 10" aria-hidden="true" focusable="false"><use href="/files/sprite.svg?v=abc#icon-dot"></use></svg>',
            $this->createRenderer(['viewBox' => '0 0 10 10', 'title' => ''])->render('icon-dot'),
        );
    }

    public function testRendersAnIconWithTitleAndParameters(): void
    {
        $svg = $this->createRenderer(['viewBox' => '0 0 24 24', 'title' => 'Menu & more'])->render(
            'icon-dot',
            new SvgParameters('custom', 'my-id', '24', '32'),
        );

        $this->assertSame(
            '<svg id="my-id" class="svg-icon icon-dot custom" viewBox="0 0 24 24" width="24" height="32" title="Menu &amp; more" role="img" aria-label="Menu &amp; more"><title>Menu &amp; more</title><use href="/files/sprite.svg?v=abc#icon-dot"></use></svg>',
            $svg,
        );
    }

    public function testReturnsNullForUnknownSymbols(): void
    {
        $repository = $this->createStub(SvgSpriteRepository::class);
        $repository
            ->method('findSymbol')
            ->willReturn(null)
        ;

        $this->assertNull((new SpriteIconRenderer($repository))->render('unknown'));
    }

    /**
     * @param array{viewBox: string, title: string} $symbol
     */
    private function createRenderer(array $symbol): SpriteIconRenderer
    {
        $repository = $this->createMock(SvgSpriteRepository::class);
        $repository
            ->expects($this->once())
            ->method('findSymbol')
            ->with('icon-dot')
            ->willReturn(['path' => 'files/sprite.svg', 'hash' => 'abc', ...$symbol])
        ;

        return new SpriteIconRenderer($repository);
    }
}
