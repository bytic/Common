<?php

declare(strict_types=1);

namespace ByTIC\Common\Tests\Fixtures\Forms;

use ByTIC\Common\Forms\AbstractModelForm;

class ArticleForm extends AbstractModelForm
{
    public function initialize()
    {
        parent::initialize();
        $this->addInput('title', 'Title', true);
        $this->addInput('tags', 'Tags');
        $this->getElement('tags')->setOption('mapped', false);
    }

    public function saveModel()
    {
        $this->getModel()->saved = true;
    }
}
