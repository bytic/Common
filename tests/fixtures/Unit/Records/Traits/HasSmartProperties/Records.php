<?php

namespace ByTIC\Common\Tests\Fixtures\Unit\Records\Traits\HasSmartProperties;

use ByTIC\Common\Records\Traits\HasSmartProperties\RecordsTrait;
use Nip\Records\RecordManager as AbstractRecords;

/**
 * Class Records
 * @package ByTIC\Common\Tests\Fixtures\Unit\Records\Traits\HasSmartProperties
 */
class Records extends AbstractRecords
{
    use RecordsTrait;

    public function registerSmartProperties()
    {
        $this->registerSmartProperty('status');
        $this->registerSmartProperty('registration_status');
    }

    /**
     * The order of the status classes, and so the default one. Without it, both follow the order of the files on the disk.
     */
    public function getStatusNames(): array
    {
        return ['Allocated', 'Applicant'];
    }

    public function getRegistrationStatusNames(): array
    {
        return ['FreeConfirmed', 'PaidConfirmed', 'Unpaid', 'Unregistered'];
    }

    /** @noinspection PhpMissingParentCallCommonInspection
     * @return string
     */
    public function getModelNamespace()
    {
        return 'ByTIC\Common\Tests\Fixtures\Unit\Records\Traits\HasSmartProperties\\';
    }
}
