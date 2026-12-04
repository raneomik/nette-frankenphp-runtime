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

Assert::type(FrankenphpRunner::class, $factory->create('frankenphp', $bootstrap));
Assert::type(DefaultRunner::class, $factory->create('nette', $bootstrap));
Assert::type(DefaultRunner::class, $factory->create('', $bootstrap));
