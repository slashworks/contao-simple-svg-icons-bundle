<?php

declare(strict_types=1);

/*
 * This file is part of Contao Simple SVG Icons Bundle.
 *
 * (c) slashworks
 *
 * @license LGPL-3.0-or-later
 */

namespace Slashworks\ContaoSimpleSvgIconsBundle;

use Contao\FilesModel;
use Contao\System;
use Slashworks\ContaoSimpleSvgIconsBundle\Svg\SvgSpriteRepository;

/**
 * @deprecated since 3.2, to be removed in 4.0; use the SvgSpriteRepository service instead
 */
class SimpleSvgIcons
{
    /**
     * @return list<array{path: string, symbols: list<string>}>
     */
    public static function getSvgIconFiles(): array
    {
        trigger_deprecation('slashworks/contao-simple-svg-icons-bundle', '3.2', 'Using "%s" is deprecated, use the "%s" service instead.', __METHOD__, SvgSpriteRepository::class);

        return array_map(
            static fn (array $file): array => ['path' => $file['path'], 'symbols' => array_map('strval', array_keys($file['symbols']))],
            self::getRepository()->getSpriteFiles(),
        );
    }

    /**
     * @return array{path: string, symbols: list<string>}
     */
    public static function getSvgSymbolsFromFile(FilesModel $fileModel): array
    {
        trigger_deprecation('slashworks/contao-simple-svg-icons-bundle', '3.2', 'Using "%s" is deprecated, use the "%s" service instead.', __METHOD__, SvgSpriteRepository::class);

        $file = self::getRepository()->parseSpriteFile($fileModel->path);

        return [
            'path' => $fileModel->path,
            'symbols' => null === $file ? [] : array_map('strval', array_keys($file['symbols'])),
        ];
    }

    public static function getViewboxForFileAndSymbol(string $path, string $symbol): string
    {
        trigger_deprecation('slashworks/contao-simple-svg-icons-bundle', '3.2', 'Using "%s" is deprecated, use the "%s" service instead.', __METHOD__, SvgSpriteRepository::class);

        return self::getRepository()->parseSpriteFile($path)['symbols'][$symbol]['viewBox'] ?? '';
    }

    public static function getTitleForFileAndSymbol(string $path, string $symbol): string
    {
        trigger_deprecation('slashworks/contao-simple-svg-icons-bundle', '3.2', 'Using "%s" is deprecated, use the "%s" service instead.', __METHOD__, SvgSpriteRepository::class);

        return self::getRepository()->parseSpriteFile($path)['symbols'][$symbol]['title'] ?? '';
    }

    private static function getRepository(): SvgSpriteRepository
    {
        return System::getContainer()->get(SvgSpriteRepository::class);
    }
}
