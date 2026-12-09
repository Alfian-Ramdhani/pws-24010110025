<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CityRequest;
use App\Http\Resources\CityResource;
use App\Models\City;
use App\Models\Province;

class CityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return CityResource::collection(City::orderBy('code')->paginate(10));
    }

    /**
     * Display the cities of one province.
     */
    public function byProvince(Province $province)
    {
        return CityResource::collection($province->cities()->orderBy('code')->paginate(10));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CityRequest $request)
    {
        $city = City::create($request->validated());

        return new CityResource($city);
    }

    /**
     * Display the specified resource.
     */
    public function show(City $city)
    {
        $city->load('province');

        return new CityResource($city);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CityRequest $request, City $city)
    {
        $city->update($request->validated());

        return new CityResource($city);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(City $city)
    {
        if ($city->districts()->exists()) {
            return response()->json(['message' => 'City still has districts.'], 409);
        }

        $city->delete();

        return response()->noContent();
    }
}
