<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProvinceRequest;
use App\Http\Resources\ProvinceResource;
use App\Models\Province;

class ProvinceController extends Controller
{
    public function index()
    {
        return ProvinceResource::collection(Province::orderBy('id')->paginate(10));
    }

    public function store(ProvinceRequest $request)
    {
        $province = Province::create($request->validated());

        return new ProvinceResource($province);
    }

    public function show(Province $province)
    {
        return new ProvinceResource($province);
    }

    public function update(ProvinceRequest $request, Province $province)
    {
        $province->update($request->validated());

        return new ProvinceResource($province);
    }

    public function destroy(Province $province)
    {
        if ($province->cities()->exists()) {
            return response()->json(['message' => 'Province still has cities.'], 409);
        }

        $province->delete();

        return response()->noContent();
    }
}
