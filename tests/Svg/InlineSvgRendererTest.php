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

use Contao\FilesModel;
use PHPUnit\Framework\TestCase;
use Slashworks\ContaoSimpleSvgIconsBundle\Svg\InlineSvgRenderer;
use Slashworks\ContaoSimpleSvgIconsBundle\Svg\SvgParameters;
use Slashworks\ContaoSimpleSvgIconsBundle\Tests\FrameworkMockTrait;

class InlineSvgRendererTest extends TestCase
{
    use FrameworkMockTrait;

    private const FIXTURES = __DIR__.'/../Fixtures';

    public function testRendersTheFileInline(): void
    {
        $svg = $this->render('inline.svg', new SvgParameters('custom', 'my-id'));

        $this->assertStringStartsWith('<svg', $svg);
        $this->assertStringNotContainsString('<?xml', $svg);

        $attributes = $this->getAttributes($svg);
        $this->assertSame('svg-inline custom', $attributes['class']);
        $this->assertSame('my-id', $attributes['id']);
        $this->assertSame('200', $attributes['width']);
        $this->assertSame('100', $attributes['height']);
    }

    public function testResizesKeepingTheAspectRatio(): void
    {
        $attributes = $this->getAttributes($this->render('inline.svg', new SvgParameters(width: '120')));
        $this->assertSame(['120', '60'], [$attributes['width'], $attributes['height']]);

        $attributes = $this->getAttributes($this->render('inline.svg', new SvgParameters(height: '80')));
        $this->assertSame(['160', '80'], [$attributes['width'], $attributes['height']]);

        $attributes = $this->getAttributes($this->render('inline.svg', new SvgParameters(width: '50', height: '50')));
        $this->assertSame(['50', '50'], [$attributes['width'], $attributes['height']]);
    }

    public function testDoesNotResizeSvgsWithUndefinedSize(): void
    {
        $attributes = $this->getAttributes($this->render('undefined-size.svg', new SvgParameters(width: '120')));

        $this->assertArrayNotHasKey('width', $attributes);
        $this->assertSame('svg-inline', $attributes['class']);
    }

    public function testReturnsNullForInvalidFiles(): void
    {
        $renderer = new InlineSvgRenderer($this->mockFramework([]), self::FIXTURES);

        $this->assertNull($renderer->renderFile(self::FIXTURES.'/files/missing.svg'));
        $this->assertNull($renderer->renderFile(self::FIXTURES.'/files/broken.svg'));
    }

    public function testResolvesTheFileByUuid(): void
    {
        $models = [
            'svg' => (object) ['path' => 'files/inline.svg', 'extension' => 'svg'],
            'png' => (object) ['path' => 'files/inline.png', 'extension' => 'png'],
        ];

        $framework = $this->mockFramework([
            FilesModel::class => ['findByUuid' => static fn (string $uuid): object|null => $models[$uuid] ?? null],
        ]);

        $renderer = new InlineSvgRenderer($framework, self::FIXTURES);

        $this->assertStringStartsWith('<svg', (string) $renderer->render('svg'));
        $this->assertNull($renderer->render('png'));
        $this->assertNull($renderer->render('missing'));
    }

    private function render(string $file, SvgParameters $parameters): string
    {
        $svg = (new InlineSvgRenderer($this->mockFramework([]), self::FIXTURES))->renderFile(self::FIXTURES.'/files/'.$file, $parameters);
        $this->assertNotNull($svg);

        return $svg;
    }

    /**
     * @return array<string, string>
     */
    private function getAttributes(string $svg): array
    {
        $xml = simplexml_load_string($svg);
        $this->assertNotFalse($xml);

        $attributes = [];

        foreach ($xml->attributes() ?? [] as $name => $value) {
            $attributes[$name] = (string) $value;
        }

        return $attributes;
    }
}
