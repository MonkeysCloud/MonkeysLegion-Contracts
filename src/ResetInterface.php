<?php

declare(strict_types=1);

namespace MonkeysLegion\Contracts;

/** Discard request-local state without changing immutable application configuration. */
interface ResetInterface
{
    public function reset(): void;
}
