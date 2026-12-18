<?php

declare(strict_types=1);

namespace Raneomik\NetteFrankenPhp;

final readonly class RunnerFactory
{
    /**
     * @param \Closure(): ApplicationBootstrap $bootstrap called inside the runner, so a failing constructor is reported
     * @param ?string $mode 'frankenphp' for worker mode, anything else for the classic request cycle;
     *                      null: worker mode when FrankenPHP runs this script as a worker (FRANKENPHP_WORKER)
     *
     * @phpstan-impure its result depends on FRANKENPHP_WORKER in $_SERVER
     */
    public function create(\Closure $bootstrap, ?string $mode = null): DefaultRunner|FrankenPhpRunner
    {
        $mode ??= ($_SERVER['FRANKENPHP_WORKER'] ?? false) ? 'frankenphp' : 'nette';

        return 'frankenphp' === $mode
            ? new FrankenPhpRunner($bootstrap)
            : new DefaultRunner($bootstrap)
        ;
    }
}
