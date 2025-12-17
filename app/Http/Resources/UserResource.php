<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\User
 */
class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * Fields like 'role', 'orders_count', and 'can_edit' are only included
     * on the index route to keep the store response minimal and focused.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $isIndexRoute = $request->routeIs('api.users.index');

        return [
            'id' => $this->id,
            'email' => $this->email,
            'name' => $this->name,
            'role' => $this->when($isIndexRoute, $this->role?->value),
            'created_at' => $this->created_at?->toIso8601String(),
            'orders_count' => $this->when($isIndexRoute, $this->orders_count),
            'can_edit' => $this->when(
                $isIndexRoute,
                fn () => $this->resolveCanEdit($request)
            ),
        ];
    }

    /**
     * Resolve whether the authenticated user can edit this user.
     */
    private function resolveCanEdit(Request $request): ?bool
    {
        // Use Sanctum guard directly for optional authentication
        $currentUser = auth('sanctum')->user();

        if (! $currentUser) {
            return null;
        }

        return $currentUser->can('edit', $this->resource);
    }
}
