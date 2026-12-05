<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Route;
use App\Models\RouteStreet;
use App\Models\Street;

class RouteController extends Controller
{
    public function index()
    {
        $latestRoutes = Route::with('streets')->latest()->take(5)->get();
        return view('pages.home.index', compact('latestRoutes'));
    }

    public function searchRoutesByStreet(Request $request)
    {
        $streetName = $request->get('street');
        $streets = Street::where('name', 'like', '%' . $streetName . '%')->get();
        
        $routes = Route::whereHas('streets', function ($query) use ($streets) {
            $query->whereIn('streets.id', $streets->pluck('id'));
        })->with('streets')->get();

        $html = '';
        foreach ($routes as $route) {
            $html .= '<div class="oto-card" style="background-color: ' . $route->route_color . '">';
            $html .= '<div class="oto-card-content">';
            $html .= '<h5>' . $route->name . '</h5>';
            $html .= '<p>' . $route->streets->first()->name . ' - ' . $route->streets->last()->name . '</p>';
            $html .= '<a href="' . route('direction.show', $route->id) . '"><button class="btn btn-light">Pilih</button></a>';
            $html .= '</div>';
            $html .= '<img src="' . asset('asset/img/otogo-mobil.svg') . '" alt="Kendaraan">';
            $html .= '</div>';
        }

        return response()->json(['html' => $html]);
    }
    public function create()
    {
        return view('dashboard.jalur.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'route_code' => 'required|string|max:20|unique:routes,route_code',
            'route_color' => 'required|string|max:20',
            'depart' => 'required|string',
            'return' => 'required|string',
        ], [
            'name.required' => 'Nama jalur wajib diisi.',
            'route_code.required' => 'Kode jalur wajib diisi.',
            'route_code.unique' => 'Kode jalur sudah digunakan, silakan gunakan kode lain.',
            'route_color.required' => 'Warna jalur wajib dipilih.',
            'depart.required' => 'Minimal 1 jalan keberangkatan wajib diisi.',
            'return.required' => 'Minimal 1 jalan kembali wajib diisi.',
        ]);

        $departStreets = array_values(array_filter(array_map('trim', explode(',', $validated['depart']))));
        $returnStreets = array_values(array_filter(array_map('trim', explode(',', $validated['return']))));

        if (empty($departStreets) || empty($returnStreets)) {
            return back()
                ->withInput()
                ->withErrors(['depart' => 'Pastikan daftar jalan keberangkatan dan kembali tidak kosong.']);
        }

        $route = Route::create([
            'name' => $validated['name'],
            'route_code' => strtoupper($validated['route_code']),
            'route_color' => $validated['route_color'],
        ]);

        foreach ($departStreets as $streetName) {
            $street = Street::firstOrCreate(['name' => $streetName]);
            $route->streets()->attach($street->id, ['type' => 'depart']);
        }

        foreach ($returnStreets as $streetName) {
            $street = Street::firstOrCreate(['name' => $streetName]);
            $route->streets()->attach($street->id, ['type' => 'return']);
        }

        return redirect()->route('dashboard-jalur.index')->with('success', 'Jalur "' . $route->name . '" berhasil ditambahkan.');
    }

    public function show($id)
    {
        $route = Route::findOrFail($id);
        $departStreets = $route->streets()->wherePivot('type', 'depart')->get();
        $returnStreets = $route->streets()->wherePivot('type', 'return')->get();

        return view('dashboard.jalur.show', compact('route', 'departStreets', 'returnStreets'));
    }

    public function edit($id)
    {
        $route = Route::findOrFail($id);
        $departStreets = $route->streets()->wherePivot('type', 'depart')->pluck('name')->toArray();
        $returnStreets = $route->streets()->wherePivot('type', 'return')->pluck('name')->toArray();

        return view('dashboard.jalur.edit', compact('route', 'departStreets', 'returnStreets'));
    }

    public function update(Request $request, $id)
    {
        $route = Route::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'route_code' => 'required|string|max:20|unique:routes,route_code,' . $route->id,
            'route_color' => 'required|string|max:20',
            'depart' => 'required|string',
            'return' => 'required|string',
        ], [
            'name.required' => 'Nama jalur wajib diisi.',
            'route_code.required' => 'Kode jalur wajib diisi.',
            'route_code.unique' => 'Kode jalur sudah digunakan.',
            'route_color.required' => 'Warna jalur wajib dipilih.',
            'depart.required' => 'Minimal 1 jalan keberangkatan wajib diisi.',
            'return.required' => 'Minimal 1 jalan kembali wajib diisi.',
        ]);

        $departStreets = array_values(array_filter(array_map('trim', explode(',', $validated['depart']))));
        $returnStreets = array_values(array_filter(array_map('trim', explode(',', $validated['return']))));

        if (empty($departStreets) || empty($returnStreets)) {
            return back()->withInput()->withErrors(['depart' => 'Pastikan daftar jalan keberangkatan dan kembali tidak kosong.']);
        }

        $route->update([
            'name' => $validated['name'],
            'route_code' => strtoupper($validated['route_code']),
            'route_color' => $validated['route_color'],
        ]);

        $route->streets()->detach();

        foreach ($departStreets as $streetName) {
            $street = Street::firstOrCreate(['name' => $streetName]);
            $route->streets()->attach($street->id, ['type' => 'depart']);
        }

        foreach ($returnStreets as $streetName) {
            $street = Street::firstOrCreate(['name' => $streetName]);
            $route->streets()->attach($street->id, ['type' => 'return']);
        }

        return redirect()->route('dashboard-jalur.index')->with('success', 'Jalur "' . $route->name . '" berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $route = Route::findOrFail($id);
        $route->delete();

        return redirect()->route('jalur.index')->with('success', 'Jalur berhasil dihapus');
    }
}
