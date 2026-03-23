<?php

namespace App\Http\Controllers;

use App\Models\Amenity;
use App\Models\PropertyType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AmenityController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:show-amenities',   ['only' => ['index']]);
        $this->middleware('permission:create-amenities', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-amenities',   ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete-amenities', ['only' => ['destroy']]);
    }

    public function index()
    {
        $amenities = Amenity::with(['creator', 'propertyType'])
            ->withCount('properties')
            ->orderBy('name')
            ->get();

        return view('amenities.index', compact('amenities'));
    }

    public function create()
    {
        $propertyTypes = PropertyType::orderBy('name')->get();
        return view('amenities.create', compact('propertyTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:120|unique:amenities,name',
            'description'      => 'nullable|string|max:1000',
            'property_type_id' => 'nullable|exists:property_types,id',
        ]);

        Amenity::create([
            'name'             => $validated['name'],
            'description'      => $validated['description'],
            'property_type_id' => $validated['property_type_id'],
            'created_by'       => auth()->id(),
        ]);

        return redirect()->route('amenities.index')
            ->with('success', 'Amenity created successfully.');
    }

    public function edit(Amenity $amenity)
    {
        $propertyTypes = PropertyType::orderBy('name')->get();
        return view('amenities.edit', compact('amenity', 'propertyTypes'));
    }

    public function update(Request $request, Amenity $amenity)
    {
        $validated = $request->validate([
            'name'             => [
                'required',
                'string',
                'max:120',
                Rule::unique('amenities')->ignore($amenity->id),
            ],
            'description'      => 'nullable|string|max:1000',
            'property_type_id' => 'nullable|exists:property_types,id',
        ]);

        $amenity->update($validated);

        return redirect()->route('amenities.index')
            ->with('success', 'Amenity updated successfully.');
    }

    public function destroy(Amenity $amenity)
    {
        if ($amenity->properties()->exists()) {
            return back()->with('error', 'Cannot delete this amenity because it is used by one or more properties.');
        }

        $amenity->delete();

        return redirect()->route('amenities.index')
            ->with('success', 'Amenity deleted successfully.');
    }
}