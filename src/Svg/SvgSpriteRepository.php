<?php

declare(strict_types=1);

/*
 * This file is part of Contao Simple SVG Icons Bundle.
 *
 * (c) slashworks
 *
 * @license LGPL-3.0-or-later
 */

namespace Slashworks\ContaoSimpleSvgIconsBundle\Svg;

use Contao\CoreBundle\Framework\ContaoFramework;
use Contao\FilesModel;
use Contao\StringUtil;
use Contao\ThemeModel;
use Symfony\Contracts\Service\ResetInterface;

/**
 * Provides the SVG sprite files selected in the themes and their symbols.
 *
 * Every sprite file is parsed only once per request.
 *
 * @phpstan-type Symbol array{viewBox: string, title: string}
 * @phpstan-type SpriteFile array{path: string, hash: string, symbols: array<string, Symbol>}
 */
class SvgSpriteRepository implements ResetInterface
{
    /**
     * @var list<SpriteFile>|null
     */
    private array|null $spriteFiles = null;

    public function __construct(
        private readonly ContaoFramework $framework,
        private readonly string $projectDir,
    ) {
    }

    /**
     * Returns all SVG sprite files selected in any theme.
     *
     * @return list<SpriteFile>
     */
    public function getSpriteFiles(): array
    {
        if (null !== $this->spriteFiles) {
            return $this->spriteFiles;
        }

        $this->framework->initialize();

        $spriteFiles = [];
        $seen = [];

        $themes = $this->framework->getAdapter(ThemeModel::class)->findAll();

        foreach ($themes ?? [] as $theme) {
            /** @phpstan-ignore property.notFound */
            $uuids = StringUtil::deserialize($theme->iconFiles, true);

            foreach ($uuids as $uuid) {
                $fileModel = $this->framework->getAdapter(FilesModel::class)->findByUuid($uuid);

                if (null === $fileModel || 'svg' !== strtolower((string) $fileModel->extension) || isset($seen[$fileModel->path])) {
                    continue;
                }

                $seen[$fileModel->path] = true;
                $spriteFile = $this->parseSpriteFile($fileModel->path);

                if (null !== $spriteFile) {
                    $spriteFiles[] = $spriteFile;
                }
            }
        }

        return $this->spriteFiles = $spriteFiles;
    }

    /**
     * Finds a symbol by its ID in the selected sprite files.
     *
     * @return array{path: string, hash: string, viewBox: string, title: string}|null
     */
    public function findSymbol(string $symbolId): array|null
    {
        foreach ($this->getSpriteFiles() as $spriteFile) {
            if (isset($spriteFile['symbols'][$symbolId])) {
                return [
                    'path' => $spriteFile['path'],
                    'hash' => $spriteFile['hash'],
                    ...$spriteFile['symbols'][$symbolId],
                ];
            }
        }

        return null;
    }

    /**
     * @return list<string>
     */
    public function getAllSymbolIds(): array
    {
        $ids = [];

        foreach ($this->getSpriteFiles() as $spriteFile) {
            foreach (array_keys($spriteFile['symbols']) as $id) {
                $ids[] = (string) $id;
            }
        }

        return array_values(array_unique($ids));
    }

    /**
     * Parses an SVG sprite file relative to the project directory.
     *
     * @return SpriteFile|null
     */
    public function parseSpriteFile(string $path): array|null
    {
        $absolutePath = $this->projectDir.'/'.ltrim($path, '/');

        if (!is_file($absolutePath) || !is_readable($absolutePath)) {
            return null;
        }

        $previous = libxml_use_internal_errors(true);
        $xml = simplexml_load_file($absolutePath, null, LIBXML_NONET);

        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (false === $xml) {
            return null;
        }

        $symbols = [];

        foreach ($xml->xpath('//*[local-name()="symbol"][@id]') ?: [] as $symbol) {
            $attributes = $symbol->attributes();
            $id = (string) $attributes['id'];

            if ('' === $id || isset($symbols[$id])) {
                continue;
            }

            $symbols[$id] = [
                'viewBox' => (string) $attributes['viewBox'],
                'title' => $this->getSymbolTitle($symbol),
            ];
        }

        return [
            'path' => ltrim($path, '/'),
            'hash' => (string) hash_file('md5', $absolutePath),
            'symbols' => $symbols,
        ];
    }

    public function reset(): void
    {
        $this->spriteFiles = null;
    }

    /**
     * Uses the title attribute or, if not set, a <title> child element.
     */
    private function getSymbolTitle(\SimpleXMLElement $symbol): string
    {
        $title = trim((string) $symbol->attributes()['title']);

        if ('' !== $title) {
            return $title;
        }

        foreach ($symbol->children() as $child) {
            if ('title' === $child->getName()) {
                return trim((string) $child);
            }
        }

        return '';
    }
}
