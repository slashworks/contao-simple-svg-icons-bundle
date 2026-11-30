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
use Contao\ImagineSvg\Imagine;
use Contao\ImagineSvg\SvgBox;
use Imagine\Image\Box;

/**
 * Renders an SVG file from the file system inline.
 */
class InlineSvgRenderer
{
    public function __construct(
        private readonly ContaoFramework $framework,
        private readonly string $projectDir,
    ) {
    }

    public function render(string $uuid, SvgParameters $parameters = new SvgParameters()): string|null
    {
        $this->framework->initialize();

        $fileModel = $this->framework->getAdapter(FilesModel::class)->findByUuid($uuid);

        if (null === $fileModel || 'svg' !== strtolower((string) $fileModel->extension)) {
            return null;
        }

        return $this->renderFile($this->projectDir.'/'.$fileModel->path, $parameters);
    }

    public function renderFile(string $absolutePath, SvgParameters $parameters = new SvgParameters()): string|null
    {
        if (!is_file($absolutePath) || !is_readable($absolutePath)) {
            return null;
        }

        try {
            $image = (new Imagine())->open($absolutePath);
        } catch (\Throwable) {
            return null;
        }

        $width = null !== $parameters->width ? (float) $parameters->width : 0.0;
        $height = null !== $parameters->height ? (float) $parameters->height : 0.0;
        $size = $image->getSize();

        // An SVG with an undefined size cannot be resized
        if (($width > 0 || $height > 0) && SvgBox::TYPE_NONE !== $size->getType() && $size->getWidth() > 0 && $size->getHeight() > 0) {
            $ratio = $size->getHeight() / $size->getWidth();

            if ($width <= 0) {
                $width = $height / $ratio;
            } elseif ($height <= 0) {
                $height = $width * $ratio;
            }

            $image->resize(new Box(max(1, (int) round($width)), max(1, (int) round($height))));
        }

        $previous = libxml_use_internal_errors(true);
        $svg = simplexml_load_string($image->get('svg'), null, LIBXML_NONET);

        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (false === $svg) {
            return null;
        }

        if (null !== $parameters->id) {
            $svg['id'] = $parameters->id;
        }

        $svg['class'] = 'svg-inline'.(null !== $parameters->class ? ' '.$parameters->class : '');

        $dom = dom_import_simplexml($svg);

        return $dom->ownerDocument?->saveXML($dom) ?: null;
    }
}
