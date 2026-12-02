<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Route;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $totalRoutes = Route::count();
        $totalDrivers = User::where('role', 'driver')->count();
        $totalUsers = User::count();
        $latestRoutes = Route::with('streets')->latest()->take(5)->get();

        return view('dashboard.home.index', compact('totalRoutes', 'totalDrivers', 'totalUsers', 'latestRoutes'));
    }
    public function showJalur(){
        $routes = Route::all();
        return view('dashboard.jalur.index', compact('routes'));
    }
    public function showPendingDriver(){
        $pendingDrivers = User::where('role', 'driver')->get();
        return view('dashboard.driver.pending', compact('pendingDrivers'));
    }

    public function showAllDriver(){
        $allDriver = User::where('role', 'driver')->get();
        return view('dashboard.driver.index', compact('allDriver'));
    }
    public function showReportDriver(){
        $drivers = User::where('role', 'driver')->get();
        return view('dashboard.driver.report', compact('drivers'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function createJalur(){
        return view('dashboard.jalur.create');
    }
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
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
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
