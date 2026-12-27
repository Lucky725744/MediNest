<?php

namespace App\Modules\ShippingAddresses\Repositories;

use App\Modules\ShippingAddresses\Models\ShippingAddress;
use App\Modules\ShippingAddresses\Repositories\Contracts\ShippingAddressRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ShippingAddressRepository implements ShippingAddressRepositoryInterface
{
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        return ShippingAddress::with('user')
            ->when($filters['search'] ?? null, fn ($q, $search) =>
                $q->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($user) =>
                            $user->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                        );
                })
            )
            ->when($filters['user_id'] ?? null, fn ($q, $userId) => $q->where('user_id', $userId))
            ->when(isset($filters['is_default']), fn ($q) => $q->where('is_default', $filters['is_default']))
            ->latest()
            ->paginate($perPage);
    }

    public function all(array $filters = []): Collection
    {
        return ShippingAddress::with('user')
            ->when($filters['user_id'] ?? null, fn ($q, $userId) => $q->where('user_id', $userId))
            ->orderByDesc('is_default')
            ->latest()
            ->get();
    }

    public function findById(int $id): ?ShippingAddress
    {
        return ShippingAddress::with('user')->find($id);
    }

    public function create(array $data): ShippingAddress
    {
        return ShippingAddress::create($data)->load('user');
    }

    public function update(int $id, array $data): ShippingAddress
    {
        $address = ShippingAddress::findOrFail($id);
        $address->update($data);

        return $address->load('user');
    }

    public function delete(int $id): bool
    {
        return ShippingAddress::findOrFail($id)->delete();
    }
}
