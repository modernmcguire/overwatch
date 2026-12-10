<?php

namespace ModernMcGuire\Overwatch\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \ModernMcGuire\Overwatch\Overwatch
 */
class Overwatch extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \ModernMcGuire\Overwatch\Overwatch::class;
    }
}
