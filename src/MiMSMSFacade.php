<?php

namespace MiMSMS;

use Illuminate\Support\Facades\Facade;

class MiMSMSFacade extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return MiMSMSManager::class;
    }
}
