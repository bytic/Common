<?php

declare(strict_types=1);

namespace ByTIC\Common\Forms;

use ByTIC\Common\CommonServiceProvider;
use Nip\Form\FormModel;
use Symfony\Component\Security\Csrf\CsrfToken;

/**
 * Form of a model that works as a Symfony form: a CSRF token protects it, and text is stored as it was
 * typed. So templates have to escape it, with $this->e($text).
 *
 * All elements are read from the model and saved to it, except those with the option "mapped" set to false.
 */
abstract class AbstractModelForm extends FormModel
{
    protected const CSRF_FIELD = '_token';

    private string $submittedToken = '';

    public function initialize()
    {
        parent::initialize();
        $this->setOption('plain_text', true);
        $this->setRendererType('bootstrap5');
        $this->setMethod('post');
        $this->setAction('');
        $this->addHidden(static::CSRF_FIELD, static::CSRF_FIELD);
        $this->getElement(static::CSRF_FIELD)->setOption('mapped', false)->setValue(
            app(CommonServiceProvider::CSRF_TOKEN_MANAGER)->getToken($this->getCsrfTokenId())->getValue()
        );
    }

    public function processValidation()
    {
        parent::processValidation();
        $token = new CsrfToken($this->getCsrfTokenId(), $this->submittedToken);
        if (!app(CommonServiceProvider::CSRF_TOKEN_MANAGER)->isTokenValid($token)) {
            $this->addError($this->getCsrfMessage());
        }
    }

    public function saveToModel()
    {
        foreach ($this->getMappedElements() as $name => $element) {
            $this->getModel()->{$name} = $element->getValue('model');
        }
    }

    /**
     * The text of an element, as it was typed. Line breaks are always "\n".
     */
    protected function text(string $name): string
    {
        $value = $this->getElement($name)?->getValue();

        return is_scalar($value) ? (string) $value : '';
    }

    protected function getDataFromRequest($request)
    {
        // Not the value of the element: that is the valid token when the request has none
        $token = $request[static::CSRF_FIELD] ?? '';
        $this->submittedToken = is_string($token) ? $token : '';
        array_walk_recursive($request, static function (&$value) {
            $value = is_string($value) ? str_replace("\r\n", "\n", $value) : $value;
        });
        parent::getDataFromRequest($request);
    }

    protected function getDataFromModel()
    {
        foreach ($this->getMappedElements() as $name => $element) {
            if (isset($this->getModel()->{$name})) {
                $element->getData($this->getModel()->{$name}, 'model');
            }
        }
    }

    /**
     * @return array<string, \Nip\Form\Elements\AbstractElement>
     */
    protected function getMappedElements(): array
    {
        return array_filter(
            $this->getElements() ?: [],
            static fn ($element) => !$element instanceof \Nip_Form_Element_File && $element->getOption('mapped') !== false
        );
    }

    protected function getCsrfTokenId(): string
    {
        return static::class;
    }

    protected function getCsrfMessage(): string
    {
        return 'The form has expired. Please send it again.';
    }
}
