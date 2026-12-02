<?php

declare(strict_types=1);

namespace Nitsan\NsGoogleMap\ViewHelpers;

/*
 *  Copyright notice
 *
 *  (c) 2012 Marc Hirdes <Marc_Hirdes@gmx.de>, GmbH
 *  (c) 2026 NITSAN Technologies Pvt Ltd
 *
 *  All rights reserved
 *
 *  This script is part of the TYPO3 project. The TYPO3 project is
 *  free software; you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation; either version 3 of the License, or
 *  (at your option) any later version.
 *
 *  The GNU General Public License can be found at
 *  http://www.gnu.org/copyleft/gpl.html.
 *
 *  This script is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *
 *  This copyright notice MUST APPEAR in all copies of the script!
 */

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * Escapes a string for safe use inside a JavaScript string literal.
 *
 * Kept for backward compatibility with overridden Fluid templates that still
 * wrap values as: title: '<nsgooglemap:escape>...</nsgooglemap:escape>'
 */
class EscapeViewHelper extends AbstractViewHelper
{
    protected $escapeChildren = false;
    protected $escapeOutput = false;

    public function render(): string
    {
        $value = (string)$this->renderChildren();
        // Strip surrounding quotes from json_encode so callers can keep their own quotes.
        $encoded = json_encode(
            $value,
            JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE
        );

        if ($encoded === false) {
            return '';
        }

        return substr($encoded, 1, -1);
    }
}
