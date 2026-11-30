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

use PHPUnit\Framework\TestCase;
use Slashworks\ContaoSimpleSvgIconsBundle\ContaoSimpleSvgIconsBundle;

class ContaoSimpleSvgIconsBundleTest extends TestCase
{
    public function testReturnsTheBundleRootAsPath(): void
    {
        $bundle = new ContaoSimpleSvgIconsBundle();

        $this->assertSame(\dirname(__DIR__), $bundle->getPath());
        $this->assertFileExists($bundle->getPath().'/config/services.yaml');
        $this->assertDirectoryExists($bundle->getPath().'/contao');
        $this->assertFileExists($bundle->getPath().'/public/backend/backend.css');
    }
}
