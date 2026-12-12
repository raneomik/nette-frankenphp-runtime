# Nette FrankenPHP runtime

Runs a [Nette](https://nette.org) application in [FrankenPHP](https://frankenphp.dev) **worker mode**,
or in the classic request cycle (PHP built-in server, php-fpm), from the same `www/index.php`.

```bash
composer require raneomik/nette-frankenphp-runtime
```

## Usage

Your `Bootstrap` implements `Raneomik\NetteFrankenphp\ApplicationBootstrap`
(`isDebug()`, `prepare()`, `createContainer()`), then:

```php
// www/index.php
require __DIR__ . '/../vendor/autoload.php';

new Raneomik\NetteFrankenphp\RunnerFactory()
	->create(static fn () => new App\Bootstrap())
	->run();
```

Worker mode when FrankenPHP runs `index.php` as a worker (it sets `FRANKENPHP_WORKER`), the classic cycle otherwise.
To force one: `->create($bootstrap, 'frankenphp')` or `'nette'`.

## What worker mode does

- **Production**: `prepare()` once per worker, a fresh DI container per request.
  The worker restarts after `MAX_REQUESTS` requests (default 1000, `-1` = never).
- **Debug**: `prepare()` and the container per request (correct Tracy time and memory metrics),
  Tracy's bluescreen on errors, and the worker exits after each request so code changes are picked up.
- **An exception that leaves the request handler** (e.g. a container that does not compile) is logged
  and answered with Tracy's 500 page. Without this, FrankenPHP reports it as an engine error that Tracy
  never sees: an empty 500 and no log line.

## License

[MIT](LICENSE)
