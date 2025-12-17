<?php

use App\Enums\UserRole;

describe('UserRole enum', function () {
    it('has correct values', function () {
        expect(UserRole::Administrator->value)->toBe('administrator');
        expect(UserRole::Manager->value)->toBe('manager');
        expect(UserRole::User->value)->toBe('user');
    });

    it('has three roles', function () {
        expect(UserRole::cases())->toHaveCount(3);
    });
});
