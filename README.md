# ByTIC Common

Base controllers, forms, models and sign in for applications on the [ByTIC framework](https://github.com/bytic/framework), built on Symfony components.

[![Latest Version on Packagist](https://img.shields.io/packagist/v/bytic/common.svg?style=flat-square)](https://packagist.org/packages/bytic/common)
[![Latest Stable Version](https://poser.pugx.org/bytic/common/v/stable)](https://packagist.org/packages/bytic/common)
[![Latest Unstable Version](https://poser.pugx.org/bytic/common/v/unstable)](https://packagist.org/packages/bytic/common)

[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE)
[![Tests](https://github.com/bytic/Common/actions/workflows/tests.yml/badge.svg)](https://github.com/bytic/Common/actions/workflows/tests.yml)
[![SensioLabsInsight](https://img.shields.io/sensiolabs/i/92329f47-7940-4b14-91e9-45330b887bdd.svg?style=flat-square)](https://insight.sensiolabs.com/projects/92329f47-7940-4b14-91e9-45330b887bdd)
[![Quality Score](https://img.shields.io/scrutinizer/g/bytic/common.svg?style=flat-square)](https://scrutinizer-ci.com/g/bytic/common)
[![StyleCI](https://styleci.io/repos/64135621/shield?branch=master)](https://styleci.io/repos/64135621)
[![Total Downloads](https://img.shields.io/packagist/dt/bytic/common.svg?style=flat-square)](https://packagist.org/packages/bytic/common)

## Installation

```bash
composer require bytic/common
```

Add the service provider in `config/app.php`:

```php
use Nip\Framework\DefaultProviders;

return [
    'providers' => DefaultProviders::with([
        ByTIC\Common\CommonServiceProvider::class,
        App\AppServiceProvider::class,
    ]),
];
```

## Controllers

```php
class PostsController extends \ByTIC\Common\Controllers\AbstractController
{
    public function show(): Response
    {
        return $this->render('show', ['post' => $this->getModelFromRequest()]);
    }
}
```

`AbstractAdminController` lists, edits and deletes models. It asks for `ROLE_ADMIN`; change the constant `ROLE` for another role.

```php
class PostsController extends \ByTIC\Common\Controllers\AbstractAdminController
{
    public function index(): void
    {
        $this->listModels();
    }

    public function edit(): void
    {
        $post = $this->getModelFromRequest();
        $this->editModel($post, 'edit', $post->title);
    }
}
```

## Forms

The controllers find `App\Forms\Posts\EditForm` for the action `edit` of posts, else `App\Forms\Posts\DetailsForm`.

```php
class DetailsForm extends \ByTIC\Common\Forms\AbstractModelForm
{
    public function initialize()
    {
        parent::initialize();
        $this->addInput('title', 'Title', true);
        // Not a field of the model
        $this->addInput('tags', 'Tags');
        $this->getElement('tags')->setOption('mapped', false);
    }
}
```

The form has a CSRF token. It stores text as it was typed, so print it with `$this->e($text)` in templates.

## Sign in

```php
$user = app(\ByTIC\Common\Security\LoginManager::class)->login($email, $password); // null if they are wrong
app(\ByTIC\Common\Security\LoginManager::class)->logout();
```

`isGranted()` and `#[IsGranted]` use the roles that the user has in the database now, not those at sign in.

For the page after the sign in, `RedirectTarget::forCurrentHost($request->query->get('redirect'), '/')` accepts only addresses of this site.

## Templates

- `$this->url('route.name', ['id' => 1])`: the URL of a route
- `$this->csrf('delete')`: the hidden field that `denyInvalidCsrfToken('delete')` of the controller checks
- `$this->currentUser()`: the signed in user, or null

The [demo application](https://github.com/bytic/demo) uses all of these.
