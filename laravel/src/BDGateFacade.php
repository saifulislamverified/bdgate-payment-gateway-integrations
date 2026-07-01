<?php

namespace BDGate\Laravel;

use Illuminate\Support\Facades\Facade;

class BDGateFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return BDGate::class;
    }
}
