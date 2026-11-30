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
 * Validated parameters of an SVG insert tag.
 */
final class SvgParameters
{
    public function __construct(
        public readonly string|null $class = null,
        public readonly string|null $id = null,
        public readonly string|null $width = null,
        public readonly string|null $height = null,
    ) {
    }

    /**
     * Creates the parameters from raw (user supplied) values. Invalid values are dropped.
     *
     * @param array<mixed> $raw
     */
    public static function fromArray(array $raw): self
    {
        return new self(
            self::sanitizeClass($raw['class'] ?? null),
            self::sanitizeId($raw['id'] ?? null),
            self::sanitizeLength($raw['width'] ?? null),
            self::sanitizeLength($raw['height'] ?? null),
        );
    }

    private static function sanitizeClass(mixed $value): string|null
    {
        if (!\is_string($value)) {
            return null;
        }

        $classes = preg_split('/\s+/', trim($value), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $classes = array_filter($classes, static fn (string $class): bool => 1 === preg_match('/^-?[_a-zA-Z][_a-zA-Z0-9-]*$/', $class));

        return $classes ? implode(' ', $classes) : null;
    }

    private static function sanitizeId(mixed $value): string|null
    {
        if (!\is_string($value) || 1 !== preg_match('/^[A-Za-z][A-Za-z0-9_:.-]*$/', $value = trim($value))) {
            return null;
        }

        return $value;
    }

    private static function sanitizeLength(mixed $value): string|null
    {
        if (!\is_string($value) && !\is_int($value)) {
            return null;
        }

        $value = trim((string) $value);

        if (1 !== preg_match('/^\d+(\.\d+)?(px|em|rem|%)?$/', $value) || (float) $value <= 0) {
            return null;
        }

        return $value;
    }
}
