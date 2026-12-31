<?php

declare(strict_types=1);

namespace ByTIC\Common\Tests\Forms;

use ByTIC\Common\CommonServiceProvider;
use ByTIC\Common\Tests\AbstractTest;
use ByTIC\Common\Tests\Fixtures\Forms\ArticleForm;
use Nip\Records\Record;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

class AbstractModelFormTest extends AbstractTest
{
    private Record $article;

    public function testSavesTheTextAsItWasTyped(): void
    {
        $text = "<b>Tom & \"Jerry\"</b> C:\\new";

        self::assertTrue($this->submit(['title' => $text, 'tags' => 'cats', '_token' => 'valid'])->execute());
        self::assertSame($text, $this->article->title);
        self::assertTrue($this->article->saved);
        self::assertNull($this->article->tags);
        self::assertNull($this->article->_token);
    }

    public function testRefusesAWrongToken(): void
    {
        $form = $this->submit(['title' => 'New', '_token' => 'wrong']);

        self::assertFalse($form->execute());
        self::assertSame('Old', $this->article->title);
    }

    public function testRefusesAMissingToken(): void
    {
        self::assertFalse($this->submit(['title' => 'New'])->execute());
        self::assertFalse($this->submit(['title' => 'New', '_token' => ['valid']])->execute());
        self::assertSame('Old', $this->article->title);
    }

    public function testQueryStringDoesNotSubmit(): void
    {
        $form = $this->form()->setRequest(Request::create('/?title=New&_token=valid'));

        self::assertFalse($form->execute());
        self::assertSame('Old', $this->article->title);
    }

    public function testPrintsTheTextOfTheModelSafely(): void
    {
        $form = $this->form();
        $this->article->title = '"><script>';
        $html = $form->render();

        self::assertStringContainsString('name="_token"', $html);
        self::assertStringNotContainsString('"><script>', $html);
        self::assertStringContainsString('&quot;&gt;&lt;script&gt;', $html);
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->article = new Record();
        $this->article->title = 'Old';

        $tokens = $this->createStub(CsrfTokenManagerInterface::class);
        $tokens->method('getToken')->willReturnCallback(static fn (string $id) => new CsrfToken($id, 'valid'));
        $tokens->method('isTokenValid')->willReturnCallback(
            static fn (CsrfToken $token) => $token->getId() === ArticleForm::class && $token->getValue() === 'valid'
        );
        app()->share(CommonServiceProvider::CSRF_TOKEN_MANAGER, $tokens);
        app()->share('url', new class () {
            public function full(): string
            {
                return '/';
            }
        });
    }

    private function submit(array $data): ArticleForm
    {
        return $this->form()->setRequest(Request::create('/', 'POST', $data));
    }

    private function form(): ArticleForm
    {
        $form = new ArticleForm();
        $form->setModel($this->article);

        return $form;
    }
}
