<?php

declare(strict_types=1);

/*
 * This file is part of Contao Simple SVG Icons Bundle.
 *
 * (c) slashworks
 *
 * @license LGPL-3.0-or-later
 */

use Contao\CoreBundle\DataContainer\PaletteManipulator;

PaletteManipulator::create()
    ->addLegend('simplesvgicons_legend', 'vars_legend', PaletteManipulator::POSITION_BEFORE)
    ->addField('iconFiles', 'simplesvgicons_legend', PaletteManipulator::POSITION_APPEND)
    ->applyToPalette('default', 'tl_theme')
;

$GLOBALS['TL_DCA']['tl_theme']['fields']['iconFiles'] = [
    'inputType' => 'fileTree',
    'eval' => ['multiple' => true, 'fieldType' => 'checkbox', 'files' => true, 'filesOnly' => true, 'extensions' => 'svg', 'tl_class' => 'clr'],
    'sql' => 'blob NULL',
];
