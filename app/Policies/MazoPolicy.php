<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Mazo;

class MazoPolicy
{
    public function update(User $user, Mazo $mazo): bool
    {
        return $mazo->proyecto->user_id === $user->id;
    }

    
}


