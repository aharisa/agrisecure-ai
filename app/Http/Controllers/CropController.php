<?php

namespace App\Http\Controllers;

use App\Models\Crop;
use App\Models\Farm;
use Illuminate\Http\Request;

class CropController extends Controller
{
    /**
     * Display all crops.
     */
    public function index(Request $request)
    {
        $query = Crop::with('farm');

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('crop_name', 'like', "%{$search}%")
                  ->orWhere('crop_type', 'like', "%{$search}%")
                  ->orWhere('growth_stage', 'like', "%{$search}%");

            });

        }

        $crops = $query->latest()->paginate(10);

        return view('crops.index', compact('crops'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        $farms = Farm::orderBy('farm_name')->get();

        return view('crops.create', compact('farms'));
    }

    /**
     * Store crop.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'farm_id'            => 'required|exists:farms,id',
            'crop_name'          => 'required|string|max:255',
            'crop_type'          => 'required|string|max:100',
            'growth_stage'       => 'required|string|max:100',
            'planting_date'      => 'nullable|date',
            'harvest_date'       => 'nullable|date|after_or_equal:planting_date',
            'water_requirement'  => 'nullable|string|max:100',
            'fertilizer'         => 'nullable|string|max:255',
            'status'             => 'required|in:active,inactive',

        ]);

        Crop::create($validated);

        return redirect()
            ->route('crops.index')
            ->with('success', 'Crop created successfully.');
    }

    /**
     * Show crop.
     */
    public function show(Crop $crop)
    {
        $crop->load('farm');

        return view('crops.show', compact('crop'));
    }

    /**
     * Edit crop.
     */
    public function edit(Crop $crop)
    {
        $farms = Farm::orderBy('farm_name')->get();

        return view('crops.edit', compact('crop', 'farms'));
    }

    /**
     * Update crop.
     */
    public function update(Request $request, Crop $crop)
    {
        $validated = $request->validate([

            'farm_id'            => 'required|exists:farms,id',
            'crop_name'          => 'required|string|max:255',
            'crop_type'          => 'required|string|max:100',
            'growth_stage'       => 'required|string|max:100',
            'planting_date'      => 'nullable|date',
            'harvest_date'       => 'nullable|date|after_or_equal:planting_date',
            'water_requirement'  => 'nullable|string|max:100',
            'fertilizer'         => 'nullable|string|max:255',
            'status'             => 'required|in:active,inactive',

        ]);

        $crop->update($validated);

        return redirect()
            ->route('crops.show', $crop)
            ->with('success', 'Crop updated successfully.');
    }

    /**
     * Delete crop.
     */
    public function destroy(Crop $crop)
    {
        $crop->delete();

        return redirect()
            ->route('crops.index')
            ->with('success', 'Crop deleted successfully.');
    }
}