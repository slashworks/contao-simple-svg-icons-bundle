<?php

declare(strict_types=1);

/*
 * This file is part of Contao Simple SVG Icons Bundle.
 *
 * (c) slashworks
 *
 * @license LGPL-3.0-or-later
 */

namespace Slashworks\ContaoSimpleSvgIconsBundle\InsertTag;

use Contao\CoreBundle\DependencyInjection\Attribute\AsInsertTag;
use Contao\CoreBundle\InsertTag\InsertTagResult;
use Contao\CoreBundle\InsertTag\OutputType;
use Contao\CoreBundle\InsertTag\ResolvedInsertTag;
use Contao\StringUtil;
use Contao\Validator;
use Slashworks\ContaoSimpleSvgIconsBundle\Svg\InlineSvgRenderer;
use Slashworks\ContaoSimpleSvgIconsBundle\Svg\SpriteIconRenderer;
use Slashworks\ContaoSimpleSvgIconsBundle\Svg\SvgParameters;

/**
 * {{svg::SYMBOL_ID?class=…&id=…&width=…&height=…}} renders a symbol of an
 * SVG sprite, {{svg::UUID?…}} renders an SVG file inline.
 */
#[AsInsertTag('svg')]
class SvgInsertTag
{
    public function __construct(
        private readonly SpriteIconRenderer $spriteIconRenderer,
        private readonly InlineSvgRenderer $inlineSvgRenderer,
    ) {
    }

    public function __invoke(ResolvedInsertTag $insertTag): InsertTagResult
    {
        [$svgId, $parameters] = self::parse((string) $insertTag->getParameters()->get(0));

        if ('' === $svgId) {
            return new InsertTagResult('', OutputType::html);
        }

        // Differentiate between a symbol of an SVG sprite and an inline SVG file
        if (Validator::isUuid($svgId)) {
            $svg = $this->inlineSvgRenderer->render($svgId, $parameters);
        } else {
            $svg = $this->spriteIconRenderer->render($svgId, $parameters);
        }

        return new InsertTagResult($svg ?? '', OutputType::html);
    }

    /**
     * @return array{0: string, 1: SvgParameters}
     */
    public static function parse(string $value): array
    {
        if (!str_contains($value, '?')) {
            return [trim($value), new SvgParameters()];
        }

        [$svgId, $query] = explode('?', $value, 2);

        $query = StringUtil::decodeEntities($query);
        $query = str_replace('[&]', '&', $query);

        parse_str($query, $raw);

        return [trim(rawurldecode($svgId)), SvgParameters::fromArray($raw)];
    }
}
