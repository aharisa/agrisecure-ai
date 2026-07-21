<?php

namespace App\Http\Controllers;

use App\Models\Farm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class FarmController extends Controller
{
    /**
     * Display all farms.
     */
    public function index(Request $request)
    {
        $query = Farm::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('farm_name', 'like', "%{$search}%")
                  ->orWhere('farm_code', 'like', "%{$search}%")
                  ->orWhere('country', 'like', "%{$search}%")
                  ->orWhere('state', 'like', "%{$search}%")
                  ->orWhere('lga', 'like', "%{$search}%");
            });
        }

        $farms = $query->latest()->paginate(10);

        return view('farms.index', compact('farms'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('farms.create');
    }

    /**
     * Store new farm.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'farm_name'      => 'required|string|max:255',
            'country'        => 'required|string|max:100',
            'state'          => 'required|string|max:100',
            'lga'            => 'nullable|string|max:100',
            'ward'           => 'nullable|string|max:100',
            'address'        => 'nullable|string|max:255',
            'latitude'       => 'nullable|numeric',
            'longitude'      => 'nullable|numeric',
            'farm_size'      => 'required|numeric|min:0',
            'size_unit'      => 'required|string|max:20',
            'soil_type'      => 'nullable|string|max:100',
            'irrigation'     => 'nullable|string|max:100',
            'status'         => 'required|in:active,inactive',
        ]);

        $validated['farm_code'] = 'FARM-' . strtoupper(Str::random(6));

        if (Auth::check()) {
            $validated['user_id'] = Auth::id();
        }

        Farm::create($validated);

        return redirect()
            ->route('farms.index')
            ->with('success', 'Farm created successfully.');
    }

    /**
     * Display one farm.
     */
    public function show(Farm $farm)
    {
        $farm->load('crops');

        return view('farms.show', compact('farm'));
    }

    /**
     * Show edit form.
     */
    public function edit(Farm $farm)
    {
        return view('farms.edit', compact('farm'));
    }

    /**
     * Update farm.
     */
    public function update(Request $request, Farm $farm)
    {
        $validated = $request->validate([
            'farm_name'      => 'required|string|max:255',
            'country'        => 'required|string|max:100',
            'state'          => 'required|string|max:100',
            'lga'            => 'nullable|string|max:100',
            'ward'           => 'nullable|string|max:100',
            'address'        => 'nullable|string|max:255',
            'latitude'       => 'nullable|numeric',
            'longitude'      => 'nullable|numeric',
            'farm_size'      => 'required|numeric|min:0',
            'size_unit'      => 'required|string|max:20',
            'soil_type'      => 'nullable|string|max:100',
            'irrigation'     => 'nullable|string|max:100',
            'status'         => 'required|in:active,inactive',
        ]);

        $farm->update($validated);

        return redirect()
            ->route('farms.show', $farm)
            ->with('success', 'Farm updated successfully.');
    }

    /**
     * Delete farm.
     */
    public function destroy(Farm $farm)
    {
        $farm->delete();

        return redirect()
            ->route('farms.index')
            ->with('success', 'Farm deleted successfully.');
    }
}