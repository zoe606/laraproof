<?php

namespace App\Actions\User;

use App\Mail\NewUserNotificationMail;
use App\Mail\WelcomeUserMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

readonly class CreateUserAction
{
    /**
     * Execute the action to create a new user.
     *
     * @param  array{email: string, password: string, name: string}  $data
     */
    public function execute(array $data): User
    {
        $user = $this->createUser($data);

        $this->queueNotifications($user);

        return $user;
    }

    /**
     * Create the user record in the database.
     *
     * @param  array{email: string, password: string, name: string}  $data
     */
    private function createUser(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);
    }

    /**
     * Queue notification emails for the new user.
     */
    private function queueNotifications(User $user): void
    {
        Mail::to($user)->queue(new WelcomeUserMail($user));
        Mail::to(config('mail.admin_address'))->queue(new NewUserNotificationMail($user));
    }
}
