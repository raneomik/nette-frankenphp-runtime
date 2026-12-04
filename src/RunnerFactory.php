<?php

declare(strict_types=1);

namespace Raneomik\NetteFrankenphp;

final readonly class RunnerFactory
{
	/**
	 * @param string $mode 'frankenphp' for worker mode, anything else for the classic request cycle
	 * @param \Closure(): ApplicationBootstrap $bootstrap called inside the runner, so a failing constructor is reported
	 */
	public function create(string $mode, \Closure $bootstrap): DefaultRunner|FrankenphpRunner
	{
		return 'frankenphp' === $mode
            ? new FrankenphpRunner($bootstrap)
            : new DefaultRunner($bootstrap)
        ;
	}
}
