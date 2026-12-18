<?php

declare(strict_types=1);

use Raneomik\NetteFrankenPhp\ApplicationBootstrap;
use Raneomik\NetteFrankenPhp\DefaultRunner;
use Raneomik\NetteFrankenPhp\FrankenPhpRunner;
use Raneomik\NetteFrankenPhp\RunnerFactory;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';

$bootstrap = static fn (): ApplicationBootstrap => throw new LogicException('not called by the factory');
$factory = new RunnerFactory();

Assert::type(FrankenPhpRunner::class, $factory->create($bootstrap, 'frankenphp'));
Assert::type(DefaultRunner::class, $factory->create($bootstrap, 'nette'));
Assert::type(DefaultRunner::class, $factory->create($bootstrap, ''));

// detected: FrankenPHP sets FRANKENPHP_WORKER for a worker script
unset($_SERVER['FRANKENPHP_WORKER']);
Assert::type(DefaultRunner::class, $factory->create($bootstrap));
$_SERVER['FRANKENPHP_WORKER'] = '1';
Assert::type(FrankenPhpRunner::class, $factory->create($bootstrap));
Assert::type(DefaultRunner::class, $factory->create($bootstrap, 'nette'), 'an explicit mode wins');
