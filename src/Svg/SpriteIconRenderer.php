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

/**
 * Renders a symbol of an SVG sprite file as <svg><use href="…"></svg>.
 */
class SpriteIconRenderer
{
    public function __construct(private readonly SvgSpriteRepository $repository)
    {
    }

    public function render(string $symbolId, SvgParameters $parameters = new SvgParameters()): string|null
    {
        $symbol = $this->repository->findSymbol($symbolId);

        if (null === $symbol) {
            return null;
        }

        // Include the symbol ID as CSS class to make targeting specific icons easier
        $classes = 'svg-icon '.$symbolId;

        if (null !== $parameters->class) {
            $classes .= ' '.$parameters->class;
        }

        $attributes = [
            'id' => $parameters->id,
            'class' => $classes,
            'viewBox' => $symbol['viewBox'] ?: null,
            'width' => $parameters->width,
            'height' => $parameters->height,
        ];

        if ('' !== $symbol['title']) {
            $attributes['title'] = $symbol['title'];
            $attributes['role'] = 'img';
            $attributes['aria-label'] = $symbol['title'];
        } else {
            $attributes['aria-hidden'] = 'true';
            $attributes['focusable'] = 'false';
        }

        // The file hash prevents caching errors after modifications of the SVG file
        $href = \sprintf('/%s?v=%s#%s', $symbol['path'], $symbol['hash'], $symbolId);

        return \sprintf(
            '<svg%s>%s<use href="%s"></use></svg>',
            self::renderAttributes($attributes),
            '' !== $symbol['title'] ? '<title>'.self::escape($symbol['title']).'</title>' : '',
            self::escape($href),
        );
    }

    /**
     * @param array<string, string|null> $attributes
     */
    private static function renderAttributes(array $attributes): string
    {
        $html = '';

        foreach ($attributes as $name => $value) {
            if (null !== $value && '' !== $value) {
                $html .= \sprintf(' %s="%s"', $name, self::escape($value));
            }
        }

        return $html;
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    }
}
