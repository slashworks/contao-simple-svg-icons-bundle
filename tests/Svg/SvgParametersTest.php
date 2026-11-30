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

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Slashworks\ContaoSimpleSvgIconsBundle\Svg\SvgParameters;

class SvgParametersTest extends TestCase
{
    /**
     * @param array<mixed>               $raw
     * @param array<string, string|null> $expected
     */
    #[DataProvider('provideParameters')]
    public function testSanitizesParameters(array $raw, array $expected): void
    {
        $parameters = SvgParameters::fromArray($raw);

        $this->assertSame($expected, [
            'class' => $parameters->class,
            'id' => $parameters->id,
            'width' => $parameters->width,
            'height' => $parameters->height,
        ]);
    }

    /**
     * @return iterable<string, array{array<string, mixed>, array<string, string|null>}>
     */
    public static function provideParameters(): iterable
    {
        yield 'empty' => [[], ['class' => null, 'id' => null, 'width' => null, 'height' => null]];

        yield 'valid' => [
            ['class' => ' foo  bar-baz ', 'id' => 'my-icon', 'width' => '24', 'height' => '1.5em'],
            ['class' => 'foo bar-baz', 'id' => 'my-icon', 'width' => '24', 'height' => '1.5em'],
        ];

        yield 'xss' => [
            ['class' => 'ok "><script>alert(1)</script>', 'id' => '"><script>', 'width' => '1" onload="x', 'height' => 'javascript:'],
            ['class' => 'ok', 'id' => null, 'width' => null, 'height' => null],
        ];

        yield 'arrays and zero' => [
            ['class' => ['a'], 'id' => ['b'], 'width' => '0', 'height' => '-5'],
            ['class' => null, 'id' => null, 'width' => null, 'height' => null],
        ];
    }
}
