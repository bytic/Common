# Changelog

## 2.1.0

### Added
- `CommonServiceProvider`: Symfony's CSRF token manager, the signed in user for Symfony's security classes, and the `LoginManager`
- `Controllers\AbstractController`: Symfony's helper methods with the views, models and forms of ByTIC
- `Controllers\AbstractAdminController`: lists, edits and deletes models for users with a role
- `Forms\AbstractModelForm`: a form with a CSRF token that stores text as it was typed
- `Security\LoginManager` and `Security\CurrentUserStorage`
- `Http\RedirectTarget`: accepts only addresses of the application
- `View\ViewFunctions`: `url()`, `csrf()` and `currentUser()` in templates
- `Records\Filters\PlainTextFilter`

### Changed
- Requires PHP 8.2 and bytic/framework 2.1
- `Library\Application` extends `Nip\Framework\Application`. The debug bar is added by its own middleware
- `config/app.php` also has the session and event providers

### Fixed
- Security: `UsersControllerTrait` redirected to any address given in the `redirect` parameter, and printed the `message` parameter as HTML
- `Library\Application`, `Security\Auth\Auth` and other classes stopped with a fatal error on current versions of the packages

### Deprecated
- `Security\Auth\Auth`: use bytic/auth with `Security\LoginManager`
