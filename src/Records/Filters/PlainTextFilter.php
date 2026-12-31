<?php

declare(strict_types=1);

namespace ByTIC\Common\Records\Filters;

use Nip\Records\Filters\Column\WildcardFilter;

/**
 * Finds a part of a text, for columns that hold the text as it was typed. The filters of bytic/orm-filters
 * search for the HTML-encoded text.
 */
class PlainTextFilter extends WildcardFilter
{
    public function cleanRequestValue($value)
    {
        return addcslashes(trim(is_scalar($value) ? (string) $value : ''), '%_\\');
    }
}
