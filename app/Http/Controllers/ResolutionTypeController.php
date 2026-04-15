<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResolutionTypeIndexRequest;
use App\Http\Resources\ResolutionTypeCollection;
use App\Http\Resources\ResolutionTypeResource;
use App\Models\ResolutionType;
use Illuminate\Http\Request;

class ResolutionTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ResolutionTypeIndexRequest $request)
    {
        $resolutionTypes = ResolutionType::getWorkTaskCountsByDate($request->fromDate(), $request->toDate());

        return $resolutionTypes->toResourceCollection();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ResolutionType $resolutionType)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ResolutionType $resolutionType)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ResolutionType $resolutionType)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ResolutionType $resolutionType)
    {
        //
    }
}
