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
use Contao\ThemeModel;
use PHPUnit\Framework\TestCase;
use Slashworks\ContaoSimpleSvgIconsBundle\Svg\SvgSpriteRepository;
use Slashworks\ContaoSimpleSvgIconsBundle\Tests\FrameworkMockTrait;

class SvgSpriteRepositoryTest extends TestCase
{
    use FrameworkMockTrait;

    private const FIXTURES = __DIR__.'/../Fixtures';

    public function testParsesSymbolsIncludingNestedOnesAndTitles(): void
    {
        $file = $this->createRepository([])->parseSpriteFile('files/sprite.svg');

        $this->assertNotNull($file);
        $this->assertSame('files/sprite.svg', $file['path']);
        $this->assertSame(md5_file(self::FIXTURES.'/files/sprite.svg'), $file['hash']);

        $this->assertSame(
            [
                'ic_menu_24px' => ['viewBox' => '0 0 24 24', 'title' => 'Menu'],
                'icon-close' => ['viewBox' => '0 0 16 16', 'title' => 'Close'],
                'icon-dot' => ['viewBox' => '0 0 10 10', 'title' => ''],
            ],
            $file['symbols'],
        );
    }

    public function testIgnoresMissingAndBrokenFiles(): void
    {
        $repository = $this->createRepository([]);

        $this->assertNull($repository->parseSpriteFile('files/missing.svg'));
        $this->assertNull($repository->parseSpriteFile('files/broken.svg'));
    }

    public function testCollectsTheSpriteFilesOfAllThemes(): void
    {
        $repository = $this->createRepository([
            ['sprite', 'missing-model'],
            [],
            ['other', 'sprite', 'not-svg', 'missing-file'],
        ]);

        $files = $repository->getSpriteFiles();

        $this->assertSame(['files/sprite.svg', 'files/other.svg'], array_column($files, 'path'));
        $this->assertSame(['ic_menu_24px', 'icon-close', 'icon-dot', 'icon-square'], $repository->getAllSymbolIds());

        // The first file wins for duplicate symbol IDs
        $this->assertSame('files/sprite.svg', $repository->findSymbol('icon-dot')['path'] ?? null);
        $this->assertSame('0 0 8 8', $repository->findSymbol('icon-square')['viewBox'] ?? null);
        $this->assertNull($repository->findSymbol('unknown'));
    }

    public function testCachesTheSpriteFilesUntilReset(): void
    {
        $counter = new \ArrayObject();

        $repository = $this->createRepository([['sprite']], $counter);
        $repository->getSpriteFiles();
        $repository->findSymbol('icon-dot');

        $this->assertCount(1, $counter);

        $repository->reset();
        $repository->getSpriteFiles();

        $this->assertCount(2, $counter);
    }

    public function testHandlesNoThemes(): void
    {
        $framework = $this->mockFramework([ThemeModel::class => ['findAll' => static fn () => null]]);

        $this->assertSame([], (new SvgSpriteRepository($framework, self::FIXTURES))->getSpriteFiles());
    }

    /**
     * @param list<list<string>>      $themes
     * @param \ArrayObject<int, bool> $findAllCalls
     */
    private function createRepository(array $themes, \ArrayObject $findAllCalls = new \ArrayObject()): SvgSpriteRepository
    {
        $files = [
            'sprite' => (object) ['path' => 'files/sprite.svg', 'extension' => 'svg'],
            'other' => (object) ['path' => 'files/other.svg', 'extension' => 'svg'],
            'not-svg' => (object) ['path' => 'files/sprite.png', 'extension' => 'png'],
            'missing-file' => (object) ['path' => 'files/missing.svg', 'extension' => 'svg'],
        ];

        $framework = $this->mockFramework([
            ThemeModel::class => [
                'findAll' => static function () use ($themes, $findAllCalls): array {
                    $findAllCalls[] = true;

                    return array_map(static fn (array $uuids): object => (object) ['iconFiles' => serialize($uuids)], $themes);
                },
            ],
            FilesModel::class => [
                'findByUuid' => static fn (string $uuid): object|null => $files[$uuid] ?? null,
            ],
        ]);

        return new SvgSpriteRepository($framework, self::FIXTURES);
    }
}
