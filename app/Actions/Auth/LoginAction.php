<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

readonly class LoginAction
{
    /**
     * Attempt to authenticate a user and create an API token.
     *
     * @param  array{email: string, password: string}  $credentials
     * @return array{user: User, token: string}|null
     */
    public function execute(array $credentials): ?array
    {
        $user = $this->findUserByEmail($credentials['email']);

        if (! $user || ! $this->verifyPassword($credentials['password'], $user->password)) {
            return null;
        }

        return [
            'user' => $user,
            'token' => $user->createToken('api-token')->plainTextToken,
        ];
    }

    /**
     * Find a user by email address.
     */
    private function findUserByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    /**
     * Verify the password against the hashed value.
     */
    private function verifyPassword(string $password, string $hashedPassword): bool
    {
        return Hash::check($password, $hashedPassword);
    }
}
