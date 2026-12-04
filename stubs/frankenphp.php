<?php

// signatures of the functions the FrankenPHP SAPI provides, for static analysis only

function frankenphp_handle_request(callable $callback): bool {}

function frankenphp_finish_request(): bool {}
