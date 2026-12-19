<?php

namespace App\Domain\Users\Actions;

use App\Domain\Users\DTOs\UpdateUserDTO;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class UpdateUserAction
{
    public function execute(User $user, UpdateUserDTO $dto): User
    {
        $data = [
            'name'           => $dto->name,
            'email'          => $dto->email,
            'role'           => $dto->role,
            'congregacao_id' => $dto->congregacaoId,
        ];

        DB::transaction(function () use ($user, $dto, $data): void {
            if ($user->email !== $dto->email) {
                Password::deleteToken($user);
            }

            if ($dto->password !== null) {
                $data['password'] = Hash::make($dto->password);
                $data['remember_token'] = Str::random(60);
            }

            $user->forceFill($data)->save();

            if ($dto->password !== null) {
                app(RevokeUserAccessAction::class)->execute($user);
            }
        });

        return $user->fresh();
    }
}