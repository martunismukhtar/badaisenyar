<?php

namespace Modules\Maps\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Maps\app\Models\FloodZone;


class MapsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $map_api = config('map.map_api');
        return view('maps::index', compact('map_api'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('maps::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        //
    }
    public function getFloodZones()
    {
        // Ambil semua data
        $zones = FloodZone::all();

        // Return JSON
        return response()->json($zones);
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('maps::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('maps::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}
