<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('Seeding users and orders...');

        // Create admin users (3)
        $this->createUsersWithOrders(
            count: 3,
            factory: User::factory()->administrator(),
            label: 'administrators'
        );

        // Create manager users (7)
        $this->createUsersWithOrders(
            count: 7,
            factory: User::factory()->manager(),
            label: 'managers'
        );

        // Create regular users (80 active)
        $this->createUsersWithOrders(
            count: 80,
            factory: User::factory(),
            label: 'active users'
        );

        // Create inactive users (10)
        $this->createUsersWithOrders(
            count: 10,
            factory: User::factory()->inactive(),
            label: 'inactive users'
        );

        $this->command->info('Seeding complete!');
        $this->command->table(
            ['Type', 'Count'],
            [
                ['Total Users', User::count()],
                ['Active Users', User::where('active', true)->count()],
                ['Inactive Users', User::where('active', false)->count()],
                ['Total Orders', Order::count()],
            ]
        );
    }

    /**
     * Create users with random number of orders.
     */
    private function createUsersWithOrders(int $count, $factory, string $label): void
    {
        $factory->count($count)->create()->each(function (User $user) {
            // Random number of orders (0-20) per user
            $orderCount = random_int(0, 20);

            if ($orderCount > 0) {
                Order::factory()->count($orderCount)->create(['user_id' => $user->id]);
            }
        });

        $this->command->info("  Created {$count} {$label}");
    }
}
