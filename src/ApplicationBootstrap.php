<?php

declare(strict_types=1);

namespace Raneomik\NetteFrankenphp;

use Nette\DI\Container;

/**
 * What the runners need from the application's own Bootstrap class.
 */
interface ApplicationBootstrap
{
    public function isDebug(): bool;

    /**
     * Once per process in production (worker mode), once per request in debug mode.
     */
    public function prepare(): void;

    /**
     * Called for every request: a Nette container is not meant to be shared between requests.
     */
    public function createContainer(): Container;
}
