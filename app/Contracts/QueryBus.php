<?php

namespace App\Contracts;

interface QueryBus
{
    /**
     * Dispatch a query to its handler
     *
     * @param  object  $query
     * @return mixed
     */
    public function dispatch($query);
}
