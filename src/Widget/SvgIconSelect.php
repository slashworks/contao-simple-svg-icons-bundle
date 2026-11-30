<?php

declare(strict_types=1);

/*
 * This file is part of Contao Simple SVG Icons Bundle.
 *
 * (c) slashworks
 *
 * @license LGPL-3.0-or-later
 */

namespace Slashworks\ContaoSimpleSvgIconsBundle\Widget;

use Contao\RadioButton;
use Contao\StringUtil;
use Contao\System;
use Slashworks\ContaoSimpleSvgIconsBundle\Svg\SpriteIconRenderer;

/**
 * Radio button widget that shows the SVG icons as options.
 */
class SvgIconSelect extends RadioButton
{
    /**
     * @var bool
     */
    protected $blnSubmitInput = true;

    public function generate(): string
    {
        $renderer = System::getContainer()->get(SpriteIconRenderer::class);
        $options = [];

        foreach ($this->arrOptions as $i => $option) {
            $value = (string) ($option['value'] ?? '');
            $label = StringUtil::specialchars(strip_tags((string) ($option['label'] ?? $value)));
            $icon = '' === $value ? '' : (string) $renderer->render($value);

            $options[] = \sprintf(
                '<div class="item"><input type="radio" name="%s" id="opt_%s" class="tl_radio" value="%s"%s%s> <label for="opt_%s" title="%s">%s<span class="invisible">%s</span></label></div>',
                $this->strName,
                $this->strId.'_'.$i,
                StringUtil::specialchars($value),
                $this->isChecked($option),
                $this->getAttributes(),
                $this->strId.'_'.$i,
                $label,
                $icon,
                $label,
            );
        }

        // Add a "no entries found" message if there are no options
        if (!$options) {
            $options[] = '<p class="tl_noopt">'.$GLOBALS['TL_LANG']['MSC']['noResult'].'</p>';
        }

        return \sprintf(
            '<fieldset id="ctrl_%s" class="tl_radio_container tl_iconselect_container%s"><legend>%s%s%s%s</legend><div class="item-container">%s</div></fieldset>%s',
            $this->strId,
            $this->strClass ? ' '.$this->strClass : '',
            $this->mandatory ? '<span class="invisible">'.$GLOBALS['TL_LANG']['MSC']['mandatory'].' </span>' : '',
            $this->strLabel,
            $this->mandatory ? '<span class="mandatory">*</span>' : '',
            $this->xlabel,
            implode('', $options),
            $this->wizard,
        );
    }
}
