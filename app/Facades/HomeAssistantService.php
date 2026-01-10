<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \App\Services\HomeAssistantService
 */
class HomeAssistantService extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \App\Services\HomeAssistantService::class;
    }
}
