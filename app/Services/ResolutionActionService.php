<?php

namespace App\Services;

use App\Models\ResolutionAction;

class ResolutionActionService
{
    public function getActions()
    {
        return ResolutionAction::all() -> toArray();
    }
}
