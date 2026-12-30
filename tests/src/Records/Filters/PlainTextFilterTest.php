<?php

declare(strict_types=1);

namespace ByTIC\Common\Tests\Records\Filters;

use ByTIC\Common\Records\Filters\PlainTextFilter;
use ByTIC\Common\Tests\AbstractTest;

class PlainTextFilterTest extends AbstractTest
{
    public function testKeepsTheTextAndEscapesWildcards(): void
    {
        $filter = new PlainTextFilter();

        self::assertSame('Tom & "Jerry"', $filter->cleanRequestValue(' Tom & "Jerry" '));
        self::assertSame('50\\% off\\_now', $filter->cleanRequestValue('50% off_now'));
        self::assertSame('', $filter->cleanRequestValue(['a']));
    }
}
