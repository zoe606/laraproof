<?php

use App\Enums\UserRole;
use App\Mail\NewUserNotificationMail;
use App\Mail\WelcomeUserMail;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

/*
|--------------------------------------------------------------------------
| POST /api/users - Create User Tests
|--------------------------------------------------------------------------
*/

describe('POST /api/users', function () {
    it('creates a user with valid data', function () {
        Mail::fake();

        $response = $this->postJson('/api/users', [
            'email' => 'john@example.com',
            'password' => 'password123',
            'name' => 'John Doe',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'message' => 'User created successfully',
            ])
            ->assertJsonPath('data.email', 'john@example.com')
            ->assertJsonPath('data.name', 'John Doe')
            ->assertJsonMissing(['password']);

        $this->assertDatabaseHas('users', [
            'email' => 'john@example.com',
            'name' => 'John Doe',
        ]);
    });

    it('returns correct response structure', function () {
        Mail::fake();

        $response = $this->postJson('/api/users', [
            'email' => 'test@example.com',
            'password' => 'password123',
            'name' => 'Test User',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id',
                    'email',
                    'name',
                    'created_at',
                ],
            ]);
    });

    it('validates email is required', function () {
        $response = $this->postJson('/api/users', [
            'password' => 'password123',
            'name' => 'John Doe',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    });

    it('validates email format', function () {
        $response = $this->postJson('/api/users', [
            'email' => 'invalid-email',
            'password' => 'password123',
            'name' => 'John Doe',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    });

    it('validates password minimum length', function () {
        $response = $this->postJson('/api/users', [
            'email' => 'john@example.com',
            'password' => 'short',
            'name' => 'John Doe',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    });

    it('validates name minimum length', function () {
        $response = $this->postJson('/api/users', [
            'email' => 'john@example.com',
            'password' => 'password123',
            'name' => 'Jo',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    });

    it('validates name maximum length', function () {
        $response = $this->postJson('/api/users', [
            'email' => 'john@example.com',
            'password' => 'password123',
            'name' => str_repeat('a', 51),
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    });

    it('rejects duplicate email', function () {
        User::factory()->create(['email' => 'existing@example.com']);

        $response = $this->postJson('/api/users', [
            'email' => 'existing@example.com',
            'password' => 'password123',
            'name' => 'John Doe',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    });

    it('queues welcome email to user', function () {
        Mail::fake();

        $this->postJson('/api/users', [
            'email' => 'john@example.com',
            'password' => 'password123',
            'name' => 'John Doe',
        ]);

        Mail::assertQueued(WelcomeUserMail::class, function ($mail) {
            return $mail->user->email === 'john@example.com';
        });
    });

    it('queues notification email to admin', function () {
        Mail::fake();

        $this->postJson('/api/users', [
            'email' => 'john@example.com',
            'password' => 'password123',
            'name' => 'John Doe',
        ]);

        Mail::assertQueued(NewUserNotificationMail::class, function ($mail) {
            return $mail->user->email === 'john@example.com';
        });
    });
});

/*
|--------------------------------------------------------------------------
| GET /api/users - List Users Tests
|--------------------------------------------------------------------------
*/

describe('GET /api/users', function () {
    it('returns paginated active users', function () {
        User::factory()->count(3)->create();

        $response = $this->getJson('/api/users');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data',
                'pagination' => [
                    'page',
                    'per_page',
                    'total',
                    'last_page',
                ],
            ]);
    });

    it('excludes inactive users', function () {
        User::factory()->create(['name' => 'Active User']);
        User::factory()->inactive()->create(['name' => 'Inactive User']);

        $response = $this->getJson('/api/users');

        $response->assertStatus(200);

        $users = $response->json('data');

        expect($users)->toHaveCount(1);
        expect($users[0]['name'])->toBe('Active User');
    });

    it('filters by search term in name', function () {
        User::factory()->create(['name' => 'John Doe']);
        User::factory()->create(['name' => 'Jane Smith']);

        $response = $this->getJson('/api/users?search=John');

        $response->assertStatus(200);

        $users = $response->json('data');

        expect($users)->toHaveCount(1);
        expect($users[0]['name'])->toBe('John Doe');
    });

    it('filters by search term in email', function () {
        User::factory()->create(['email' => 'john@example.com']);
        User::factory()->create(['email' => 'jane@example.com']);

        $response = $this->getJson('/api/users?search=john@');

        $response->assertStatus(200);

        $users = $response->json('data');

        expect($users)->toHaveCount(1);
        expect($users[0]['email'])->toBe('john@example.com');
    });

    it('sorts by name', function () {
        User::factory()->create(['name' => 'Zebra']);
        User::factory()->create(['name' => 'Apple']);

        $response = $this->getJson('/api/users?sortBy=name');

        $response->assertStatus(200);

        $users = $response->json('data');

        expect($users[0]['name'])->toBe('Apple');
        expect($users[1]['name'])->toBe('Zebra');
    });

    it('sorts by email', function () {
        User::factory()->create(['email' => 'zebra@example.com']);
        User::factory()->create(['email' => 'apple@example.com']);

        $response = $this->getJson('/api/users?sortBy=email');

        $response->assertStatus(200);

        $users = $response->json('data');

        expect($users[0]['email'])->toBe('apple@example.com');
        expect($users[1]['email'])->toBe('zebra@example.com');
    });

    it('sorts by created_at by default', function () {
        $olderUser = User::factory()->create(['created_at' => now()->subDays(2)]);
        $newerUser = User::factory()->create(['created_at' => now()->subDay()]);

        $response = $this->getJson('/api/users');

        $response->assertStatus(200);

        $users = $response->json('data');

        expect($users[0]['id'])->toBe($olderUser->id);
        expect($users[1]['id'])->toBe($newerUser->id);
    });

    it('includes orders_count', function () {
        $user = User::factory()->create();
        Order::factory()->count(5)->create(['user_id' => $user->id]);

        $response = $this->getJson('/api/users');

        $response->assertStatus(200);

        $users = $response->json('data');

        expect($users[0]['orders_count'])->toBe(5);
    });

    it('includes can_edit as null for guest users', function () {
        User::factory()->create();

        $response = $this->getJson('/api/users');

        $response->assertStatus(200);

        $users = $response->json('data');

        expect($users[0]['can_edit'])->toBeNull();
    });

    it('returns can_edit true for administrator viewing any user', function () {
        $admin = User::factory()->administrator()->create();
        $user = User::factory()->create();

        $response = $this->actingAs($admin)->getJson('/api/users');

        $response->assertStatus(200);

        $users = collect($response->json('data'));
        $targetUser = $users->firstWhere('id', $user->id);

        expect($targetUser['can_edit'])->toBeTrue();
    });

    it('returns can_edit true for manager viewing user role', function () {
        $manager = User::factory()->manager()->create();
        $user = User::factory()->create(['role' => UserRole::User]);

        $response = $this->actingAs($manager)->getJson('/api/users');

        $response->assertStatus(200);

        $users = collect($response->json('data'));
        $targetUser = $users->firstWhere('id', $user->id);

        expect($targetUser['can_edit'])->toBeTrue();
    });

    it('returns can_edit false for manager viewing admin', function () {
        $manager = User::factory()->manager()->create();
        $admin = User::factory()->administrator()->create();

        $response = $this->actingAs($manager)->getJson('/api/users');

        $response->assertStatus(200);

        $users = collect($response->json('data'));
        $targetUser = $users->firstWhere('id', $admin->id);

        expect($targetUser['can_edit'])->toBeFalse();
    });

    it('returns can_edit true for user viewing themselves', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->getJson('/api/users');

        $response->assertStatus(200);

        $users = collect($response->json('data'));
        $targetUser = $users->firstWhere('id', $user->id);

        expect($targetUser['can_edit'])->toBeTrue();
    });

    it('returns can_edit false for user viewing another user', function () {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $response = $this->actingAs($user1)->getJson('/api/users');

        $response->assertStatus(200);

        $users = collect($response->json('data'));
        $targetUser = $users->firstWhere('id', $user2->id);

        expect($targetUser['can_edit'])->toBeFalse();
    });
});
