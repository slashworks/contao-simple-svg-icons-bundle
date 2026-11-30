<?php

declare(strict_types=1);

/*
 * This file is part of Contao Simple SVG Icons Bundle.
 *
 * (c) slashworks
 *
 * @license LGPL-3.0-or-later
 */

namespace Slashworks\ContaoSimpleSvgIconsBundle\DataContainer;

use Slashworks\ContaoSimpleSvgIconsBundle\Svg\SvgSpriteRepository;

/**
 * Options callback for the svgiconselect widget: 'options_callback' =>
 * [General::class, 'getIcons'].
 */
class General
{
    public function __construct(private readonly SvgSpriteRepository $repository)
    {
    }

    /**
     * @return array<string, string>
     */
    public function getIcons(): array
    {
        $icons = [];

        foreach ($this->repository->getAllSymbolIds() as $symbolId) {
            $icons[$symbolId] = $symbolId;
        }

        return $icons;
    }
}
