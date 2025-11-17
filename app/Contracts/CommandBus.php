<?php

namespace App\Contracts;

interface CommandBus
{
    /**
     * Dispatch a command to its handler
     *
     * @param  object  $command
     * @return mixed
     */
    public function dispatch($command);
}
