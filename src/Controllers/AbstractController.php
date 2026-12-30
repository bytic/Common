<?php

declare(strict_types=1);

namespace ByTIC\Common\Controllers;

use ByTIC\Common\View\ViewFunctions;
use ByTIC\Controllers\Behaviors\HasForms;
use ByTIC\Controllers\Behaviors\HasModels;
use Nip\Controllers\AbstractController as BaseController;
use Nip\Controllers\Attributes\NotAnAction;
use Nip\Controllers\Traits\HasViewTrait;
use Nip\View\View;

/**
 * The helper methods of Symfony's AbstractController, plus the views, models and forms of ByTIC.
 */
abstract class AbstractController extends BaseController
{
    use HasViewTrait;
    use HasModels;
    use HasForms {
        getModelForm as private createModelForm;
    }

    /**
     * The form of a model, reading the request of this controller.
     */
    #[NotAnAction]
    public function getModelForm($model, $action = null)
    {
        return $this->createModelForm($model, $action)->setRequest($this->getRequest());
    }

    /**
     * App\Forms\Posts\EditForm for the action "edit" of posts, else App\Forms\Posts\DetailsForm.
     */
    protected function getModelFormClass($model, $action = null): string
    {
        $namespace = $this->getRootNamespace() . 'Forms\\'
            . (new \ReflectionClass($model->getManager()))->getShortName() . '\\';
        $class = $namespace . ucfirst((string) $action) . 'Form';

        return class_exists($class) ? $class : $namespace . 'DetailsForm';
    }

    protected function getViewObject(): View
    {
        $view = new View();
        ViewFunctions::register($view);

        return $view;
    }

    protected function isPost(): bool
    {
        return $this->getRequest()->isMethod('POST');
    }

    /**
     * For forms that print $this->csrf($id): the action goes on only for a POST request with that token.
     */
    protected function denyInvalidCsrfToken(string $id, string $field = '_token'): void
    {
        if (!$this->isPost() || !$this->isCsrfTokenValid($id, $this->getRequest()->request->getString($field))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }
    }
}
