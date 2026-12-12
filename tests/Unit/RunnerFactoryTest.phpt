<?php

declare(strict_types=1);

use Raneomik\NetteFrankenphp\ApplicationBootstrap;
use Raneomik\NetteFrankenphp\DefaultRunner;
use Raneomik\NetteFrankenphp\FrankenphpRunner;
use Raneomik\NetteFrankenphp\RunnerFactory;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';

$bootstrap = static fn (): ApplicationBootstrap => throw new LogicException('not called by the factory');
$factory = new RunnerFactory();

Assert::type(FrankenphpRunner::class, $factory->create($bootstrap, 'frankenphp'));
Assert::type(DefaultRunner::class, $factory->create($bootstrap, 'nette'));
Assert::type(DefaultRunner::class, $factory->create($bootstrap, ''));

// detected: FrankenPHP sets FRANKENPHP_WORKER for a worker script
unset($_SERVER['FRANKENPHP_WORKER']);
Assert::type(DefaultRunner::class, $factory->create($bootstrap));
$_SERVER['FRANKENPHP_WORKER'] = '1';
Assert::type(FrankenphpRunner::class, $factory->create($bootstrap));
Assert::type(DefaultRunner::class, $factory->create($bootstrap, 'nette'), 'an explicit mode wins');
