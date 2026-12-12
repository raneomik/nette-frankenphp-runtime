<?php

declare(strict_types=1);

namespace Raneomik\NetteFrankenphp;

final readonly class RunnerFactory
{
    /**
     * @param \Closure(): ApplicationBootstrap $bootstrap called inside the runner, so a failing constructor is reported
     * @param ?string $mode 'frankenphp' for worker mode, anything else for the classic request cycle;
     *                      null: worker mode when FrankenPHP runs this script as a worker (FRANKENPHP_WORKER)
     */
    public function create(\Closure $bootstrap, ?string $mode = null): DefaultRunner|FrankenphpRunner
    {
        $mode ??= ($_SERVER['FRANKENPHP_WORKER'] ?? false) ? 'frankenphp' : 'nette';

        return 'frankenphp' === $mode
            ? new FrankenphpRunner($bootstrap)
            : new DefaultRunner($bootstrap)
        ;
    }
}
