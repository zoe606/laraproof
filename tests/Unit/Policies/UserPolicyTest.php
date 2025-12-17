<?php

use App\Enums\UserRole;
use App\Models\User;
use App\Policies\UserPolicy;

describe('UserPolicy::edit', function () {
    it('allows administrator to edit any user', function () {
        $policy = new UserPolicy;

        $admin = new User(['role' => UserRole::Administrator]);
        $admin->id = 1;

        $targetUser = new User(['role' => UserRole::User]);
        $targetUser->id = 2;

        expect($policy->edit($admin, $targetUser))->toBeTrue();
    });

    it('allows administrator to edit another administrator', function () {
        $policy = new UserPolicy;

        $admin = new User(['role' => UserRole::Administrator]);
        $admin->id = 1;

        $anotherAdmin = new User(['role' => UserRole::Administrator]);
        $anotherAdmin->id = 2;

        expect($policy->edit($admin, $anotherAdmin))->toBeTrue();
    });

    it('allows manager to edit users with user role', function () {
        $policy = new UserPolicy;

        $manager = new User(['role' => UserRole::Manager]);
        $manager->id = 1;

        $user = new User(['role' => UserRole::User]);
        $user->id = 2;

        expect($policy->edit($manager, $user))->toBeTrue();
    });

    it('does not allow manager to edit another manager', function () {
        $policy = new UserPolicy;

        $manager = new User(['role' => UserRole::Manager]);
        $manager->id = 1;

        $anotherManager = new User(['role' => UserRole::Manager]);
        $anotherManager->id = 2;

        expect($policy->edit($manager, $anotherManager))->toBeFalse();
    });

    it('does not allow manager to edit administrator', function () {
        $policy = new UserPolicy;

        $manager = new User(['role' => UserRole::Manager]);
        $manager->id = 1;

        $admin = new User(['role' => UserRole::Administrator]);
        $admin->id = 2;

        expect($policy->edit($manager, $admin))->toBeFalse();
    });

    it('allows user to edit themselves', function () {
        $policy = new UserPolicy;

        $user = new User(['role' => UserRole::User]);
        $user->id = 1;

        expect($policy->edit($user, $user))->toBeTrue();
    });

    it('does not allow user to edit another user', function () {
        $policy = new UserPolicy;

        $user1 = new User(['role' => UserRole::User]);
        $user1->id = 1;

        $user2 = new User(['role' => UserRole::User]);
        $user2->id = 2;

        expect($policy->edit($user1, $user2))->toBeFalse();
    });
});
