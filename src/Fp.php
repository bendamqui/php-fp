<?php

declare(strict_types=1);

namespace Bendamqui\Fp;
use Closure;

/**
 * Pipe functions into a new function.
 *
 * @param list<callable> $fns
 * @return Closure
 */
function flow(callable ...$fns): Closure
{
    return fn(mixed $initial = null) => array_reduce(
        $fns,
        fn($arg, $fn) => $fn($arg),
        $initial
    );
}

/**
 * Pipe a value through functions
 * @param mixed $value
 * @param list<callable> $fns
 * @return mixed
 */
function pipe(mixed $value, callable ...$fns): mixed {
    return flow(...$fns)($value);
}


/**
 * Compose functions into a new function.
 *
 * @param list<callable> $fns
 * @return Closure
 */
function compose(callable ...$fns): Closure
{
    return fn(mixed $initial = null) => array_reduce(
        array_reverse($fns),
        fn($arg, $fn) => $fn($arg),
        $initial
    );
}

