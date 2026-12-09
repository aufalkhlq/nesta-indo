<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Http\Requests\IndexCustomerRequest;
use App\Http\Resources\CustomerResource;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(IndexCustomerRequest $request): JsonResponse
    {
       $customers = Customer::query()
            ->when($request->search, function (Builder $query) use ($request) {
                $query->search($request->search);
            })
            ->latest()
            ->paginate(10);
        return CustomerResource::collection($customers)
            ->response();
    }

    public function store(StoreCustomerRequest $request): JsonResponse
    {
        $customer = Customer::create($request->validated());

        return (new CustomerResource($customer))
            ->additional(['message' => 'Data Berhasil Ditambahkan'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Customer $customer): JsonResponse
    {
        return (new CustomerResource($customer))->response();
    }

    public function update(UpdateCustomerRequest $request, Customer $customer): JsonResponse
    {
        $customer->update($request->validated());

        return (new CustomerResource($customer))
            ->additional(['message' => 'Data Berhasil Diperbarui'])
            ->response();
    }

    public function destroy(Customer $customer): JsonResponse
    {
        $customer->delete();

        return response()->json(['message' => 'Data Berhasil Dihapus']);
    }
}
