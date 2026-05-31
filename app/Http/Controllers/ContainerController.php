<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Container;

class ContainerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    return response()->json(
        Container::with('trackingLogs')->get()
    );
}

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $container = Container::create([
        'container_code' => $request->container_code,
        'location' => $request->location,
        'waste_type' => $request->waste_type,
        'status' => $request->status,
    ]);

    return response()->json($container, 201);
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
