<?php

namespace App\Http\Controllers;

use App\Models\home;
use App\Http\Controllers\Controller;
use App\Models\Route;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $latestRoutes = Route::with('streets')->orderBy('created_at', 'desc')->take(5)->get();
        $streets = \App\Models\Street::orderBy('name')->pluck('name');
        return view('pages.home.home', compact('latestRoutes', 'streets'));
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
    public function show(home $home)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(home $home)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, home $home)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(home $home)
    {
        //
    }
}
