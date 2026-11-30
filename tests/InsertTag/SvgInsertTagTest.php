<?php

declare(strict_types=1);

/*
 * This file is part of Contao Simple SVG Icons Bundle.
 *
 * (c) slashworks
 *
 * @license LGPL-3.0-or-later
 */

namespace Slashworks\ContaoSimpleSvgIconsBundle\Tests\InsertTag;

use Contao\CoreBundle\InsertTag\OutputType;
use Contao\CoreBundle\InsertTag\ResolvedInsertTag;
use Contao\CoreBundle\InsertTag\ResolvedParameters;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Slashworks\ContaoSimpleSvgIconsBundle\InsertTag\SvgInsertTag;
use Slashworks\ContaoSimpleSvgIconsBundle\Svg\InlineSvgRenderer;
use Slashworks\ContaoSimpleSvgIconsBundle\Svg\SpriteIconRenderer;
use Slashworks\ContaoSimpleSvgIconsBundle\Svg\SvgParameters;

class SvgInsertTagTest extends TestCase
{
    /**
     * @param array<string, string|null> $expected
     */
    #[DataProvider('provideValues')]
    public function testParsesTheParameter(string $value, string $expectedId, array $expected): void
    {
        [$id, $parameters] = SvgInsertTag::parse($value);

        $this->assertSame($expectedId, $id);
        $this->assertSame($expected, array_filter(get_object_vars($parameters), static fn ($v): bool => null !== $v));
    }

    /**
     * @return iterable<string, array{string, string, array<string, string>}>
     */
    public static function provideValues(): iterable
    {
        yield 'plain' => ['icon-dot', 'icon-dot', []];
        yield 'query' => ['icon-dot?class=foo&width=24&height=32&id=bar', 'icon-dot', ['class' => 'foo', 'id' => 'bar', 'width' => '24', 'height' => '32']];
        yield 'encoded ampersand' => ['icon-dot?class=foo&amp;width=24', 'icon-dot', ['class' => 'foo', 'width' => '24']];
        yield 'contao ampersand' => ['icon-dot?class=foo[&]width=24', 'icon-dot', ['class' => 'foo', 'width' => '24']];
        yield 'url encoded class' => ['icon-dot?class=foo%20bar', 'icon-dot', ['class' => 'foo bar']];
        yield 'unknown parameters' => ['icon-dot?foo=bar&class=a', 'icon-dot', ['class' => 'a']];
        yield 'empty' => ['', '', []];
    }

    public function testDelegatesToTheSpriteRenderer(): void
    {
        $sprite = $this->createMock(SpriteIconRenderer::class);
        $sprite
            ->expects($this->once())
            ->method('render')
            ->with('icon-dot', $this->isInstanceOf(SvgParameters::class))
            ->willReturn('<svg>sprite</svg>')
        ;

        $inline = $this->createMock(InlineSvgRenderer::class);
        $inline
            ->expects($this->never())
            ->method('render')
        ;

        $result = (new SvgInsertTag($sprite, $inline))($this->createInsertTag('icon-dot?class=x'));

        $this->assertSame('<svg>sprite</svg>', $result->getValue());
        $this->assertSame(OutputType::html, $result->getOutputType());
    }

    public function testDelegatesUuidsToTheInlineRenderer(): void
    {
        $uuid = 'a8824458-a08e-11e9-9d96-81cb79fa7a74';

        $sprite = $this->createMock(SpriteIconRenderer::class);
        $sprite
            ->expects($this->never())
            ->method('render')
        ;

        $inline = $this->createMock(InlineSvgRenderer::class);
        $inline
            ->expects($this->once())
            ->method('render')
            ->with($uuid)
            ->willReturn('<svg>inline</svg>')
        ;

        $result = (new SvgInsertTag($sprite, $inline))($this->createInsertTag($uuid.'?width=10'));

        $this->assertSame('<svg>inline</svg>', $result->getValue());
    }

    public function testReturnsAnEmptyStringIfNothingIsFound(): void
    {
        $sprite = $this->createStub(SpriteIconRenderer::class);
        $sprite
            ->method('render')
            ->willReturn(null)
        ;

        $insertTag = new SvgInsertTag($sprite, $this->createStub(InlineSvgRenderer::class));

        $this->assertSame('', $insertTag($this->createInsertTag('unknown'))->getValue());
        $this->assertSame('', $insertTag($this->createInsertTag(''))->getValue());
    }

    private function createInsertTag(string $parameter): ResolvedInsertTag
    {
        return new ResolvedInsertTag('svg', new ResolvedParameters([$parameter]), []);
    }
}
