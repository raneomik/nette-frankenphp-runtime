<?php

declare(strict_types=1);

namespace Raneomik\NetteFrankenphp;

use Nette\Application\Application;

/**
 * The classic request cycle: PHP built-in server, php-fpm, FrankenPHP without workers.
 */
final readonly class DefaultRunner
{
    /**
     * @param \Closure(): ApplicationBootstrap $bootstrap
     */
    public function __construct(
        private \Closure $bootstrap,
    ) {
    }

    public function run(): void
    {
        $bootstrap = ($this->bootstrap)();
        $bootstrap->prepare();
        $bootstrap->createContainer()->getByType(Application::class)->run();
    }
}
