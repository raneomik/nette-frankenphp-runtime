<?php

/**
 * An exception that leaves the worker's request handler: logged, and answered with a 500 page.
 */

declare(strict_types=1);

use Raneomik\NetteFrankenphp\FrankenphpRunner;
use Tester\Assert;
use Tracy\Debugger;
use Tracy\ILogger;

require __DIR__ . '/../bootstrap.php';

$logger = new class implements ILogger {
    /** @var list<array{mixed, string}> */
    public array $logged = [];

    public function log(mixed $value, string $level = self::INFO): void
    {
        $this->logged[] = [$value, $level];
    }
};
Debugger::setLogger($logger);

$exception = new RuntimeException('container cannot be compiled');

ob_start();
(new ReflectionMethod(FrankenphpRunner::class, 'report'))->invoke(null, $exception);
$output = (string) ob_get_clean();

Assert::same([[$exception, ILogger::EXCEPTION]], $logger->logged);
Assert::same(500, http_response_code());
Assert::contains('Server Error', $output);
