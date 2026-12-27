<?php

namespace App\Modules\ShippingAddresses\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\ApiResponse;
use App\Modules\ShippingAddresses\Services\ShippingAddressService;
use App\Modules\ShippingAddresses\Resources\ShippingAddressResource;
use App\Modules\ShippingAddresses\Requests\StoreShippingAddressRequest;
use App\Modules\ShippingAddresses\Requests\UpdateShippingAddressRequest;

class ShippingAddressController extends Controller
{
    public function __construct(
        protected ShippingAddressService $service
    ) {}

    public function index(Request $request)
    {
        $addresses = $this->service->getAll(
            min($request->integer('per_page', 15), 100),
            $request->only(['search', 'user_id', 'is_default'])
        );

        return ApiResponse::success([
            'items' => ShippingAddressResource::collection($addresses->items()),
            'pagination' => [
                'current_page' => $addresses->currentPage(),
                'per_page' => $addresses->perPage(),
                'total' => $addresses->total(),
                'last_page' => $addresses->lastPage(),
                'from' => $addresses->firstItem(),
                'to' => $addresses->lastItem(),
            ],
        ], 'Shipping addresses fetched successfully.');
    }

    public function store(StoreShippingAddressRequest $request)
    {
        $address = $this->service->create($request->validated());

        return ApiResponse::success(
            new ShippingAddressResource($address),
            'Shipping address created successfully.',
            201
        );
    }

    public function show(int $id)
    {
        $address = $this->service->getById($id);

        if (!$address) {
            return ApiResponse::error('Shipping address not found.', 404);
        }

        return ApiResponse::success(
            new ShippingAddressResource($address),
            'Shipping address fetched successfully.'
        );
    }

    public function update(UpdateShippingAddressRequest $request, int $id)
    {
        $address = $this->service->update($id, $request->validated());

        return ApiResponse::success(
            new ShippingAddressResource($address),
            'Shipping address updated successfully.'
        );
    }

    public function destroy(int $id)
    {
        $this->service->delete($id);

        return ApiResponse::success(null, 'Shipping address deleted successfully.');
    }

    public function byUser(int $userId)
    {
        $addresses = $this->service->getByUser($userId);

        return ApiResponse::success(
            ShippingAddressResource::collection($addresses),
            'Customer shipping addresses fetched successfully.'
        );
    }
}
