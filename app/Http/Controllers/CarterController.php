<?php

namespace App\Http\Controllers;

use App\Models\Carter;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CarterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.carter.index');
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
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'pickup' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|string',
            'passengers' => 'required|integer|min:1|max:12',
            'carter_type' => 'required|in:half_day,full_day,one_way',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'phone.required' => 'Nomor WhatsApp/HP wajib diisi.',
            'pickup.required' => 'Titik jemput wajib diisi.',
            'destination.required' => 'Titik tujuan wajib diisi.',
            'date.required' => 'Tanggal carter wajib dipilih.',
            'date.after_or_equal' => 'Tanggal carter tidak boleh di masa lalu.',
        ]);

        $prices = [
            'one_way' => 100000,
            'half_day' => 150000,
            'full_day' => 350000,
        ];

        $labels = [
            'one_way' => 'Sekali Jalan (One Way)',
            'half_day' => 'Setengah Hari (Half Day - 8 Jam)',
            'full_day' => 'Pulang Pergi (Full Day - 18 Jam)',
        ];

        $booking = array_merge($validated, [
            'booking_code' => 'CTR-' . strtoupper(substr(md5(uniqid()), 0, 6)),
            'package_label' => $labels[$validated['carter_type']],
            'total_price' => $prices[$validated['carter_type']],
        ]);

        return redirect()->route('carter.index')->with('carter_success', $booking);
    }

    /**
     * Display the specified resource.
     */
    public function show(Carter $carter)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Carter $carter)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Carter $carter)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Carter $carter)
    {
        //
    }
}
