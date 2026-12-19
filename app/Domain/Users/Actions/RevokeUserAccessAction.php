<?php

namespace App\Domain\Users\Actions;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;

class RevokeUserAccessAction
{
    public function execute(User $user): void
    {
        Password::deleteToken($user);

        // A hospedagem utiliza sessões em banco de dados.
        if (config('session.driver') === 'database') {
            DB::connection(config('session.connection'))
                ->table(config('session.table'))
                ->where('user_id', $user->getKey())
                ->delete();
        }
    }
}
