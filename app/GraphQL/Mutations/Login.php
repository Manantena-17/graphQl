<?php

namespace App\GraphQL\Mutations;

use App\Models\User;
use GraphQL\Error\Error;
use Illuminate\Support\Facades\Hash;

final class Login
{
    /** @param array{email: string, password: string} $args */
    public function __invoke(mixed $root, array $args): array
    {
        $user = User::query()->where('email', $args['email'])->first();

        // Same message for an unknown email and a wrong password
        if (! $user || ! Hash::check($args['password'], $user->password)) {
            throw new Error('Identifiants invalides.');
        }

        return [
            'token' => $user->createToken('graphql')->plainTextToken,
            'user'  => $user,
        ];
    }
}
