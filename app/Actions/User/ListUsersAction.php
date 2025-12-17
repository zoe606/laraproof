<?php

namespace App\Actions\User;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

readonly class ListUsersAction
{
    /**
     * Execute the action to list users with filtering and pagination.
     */
    public function execute(?string $search, string $sortBy, int $page): LengthAwarePaginator
    {
        return User::query()
            ->active()
            ->withCount('orders')
            ->when($search, fn (Builder $query) => $this->applySearch($query, $search))
            ->orderBy($sortBy)
            ->paginate(config('app.per_page'), ['*'], 'page', $page);
    }

    /**
     * Apply search filter to the query.
     */
    private function applySearch(Builder $query, string $search): void
    {
        $query->where(function (Builder $query) use ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        });
    }
}
