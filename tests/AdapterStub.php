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

use Contao\CoreBundle\Framework\Adapter;

/**
 * Adapter whose static methods are replaced by closures.
 *
 * @extends Adapter<object>
 */
class AdapterStub extends Adapter
{
    /**
     * @param class-string            $class
     * @param array<string, \Closure> $methods
     */
    public function __construct(
        string $class,
        private readonly array $methods,
    ) {
        parent::__construct($class);
    }

    /**
     * @param array<mixed> $arguments
     */
    public function __call(string $name, array $arguments): mixed
    {
        return ($this->methods[$name] ?? throw new \LogicException('Unexpected call to '.$name))(...$arguments);
    }
}
