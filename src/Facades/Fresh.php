<?php

namespace Ht3aa\Fresh\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Ht3aa\Fresh\Fresh
 */
class Fresh extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Ht3aa\Fresh\Fresh::class;
    }
}
