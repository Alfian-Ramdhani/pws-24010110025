<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DistrictRequest;
use App\Http\Resources\DistrictResource;
use App\Models\City;
use App\Models\District;

class DistrictController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return DistrictResource::collection(District::orderBy('code')->paginate(10));
    }

    /**
     * Display the districts of one city.
     */
    public function byCity(City $city)
    {
        return DistrictResource::collection($city->districts()->orderBy('code')->paginate(10));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DistrictRequest $request)
    {
        $district = District::create($request->validated());

        return new DistrictResource($district);
    }

    /**
     * Display the specified resource.
     */
    public function show(District $district)
    {
        $district->load('city');

        return new DistrictResource($district);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DistrictRequest $request, District $district)
    {
        $district->update($request->validated());

        return new DistrictResource($district);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(District $district)
    {
        $district->delete();

        return response()->noContent();
    }
}
