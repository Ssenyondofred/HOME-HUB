<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyType;
use App\Models\Village;
use App\Models\Amenity;
use App\Models\PropertyGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PropertyController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:show-properties',   ['only' => ['index']]);
        $this->middleware('permission:create-properties', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-properties',   ['only' => ['edit', 'update', 'toggleActive']]);
    }

    public function index()
    {
        $properties = Property::with(['type', 'owner', 'village'])
            ->withCount('amenities')
            ->latest()
            ->get();

        return view('properties.index', compact('properties'));
    }

    public function create()
    {
        $types    = PropertyType::orderBy('name')->get();
        $villages = Village::orderBy('name')->get();
        $amenities = Amenity::with('propertyType')->orderBy('name')->get();

        return view('properties.create', compact('types', 'villages', 'amenities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'               => 'required|string|max:255',
            'type_id'             => 'required|exists:property_types,id',
            'owner_id'            => 'required|exists:users,id',
            'village_id'          => 'nullable|exists:villages,id',
            'location_description'=> 'nullable|string|max:500',
            'units'               => 'required|integer|min:1',
            'rooms'               => 'required|integer|min:1',
            'rent_fee'            => 'nullable|numeric|min:0',
            'fee_duration_days'   => 'required|integer|min:1',
            'description'         => 'nullable|string',
            'display_image'       => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_active'           => 'boolean',
            'amenities'           => 'nullable|array',
            'amenities.*'         => 'exists:amenities,id',
            'gallery'             => 'nullable|array',
            'gallery.*'           => 'file|mimes:jpg,jpeg,png,webp,mp4,mov,avi|max:20480', // 20MB
        ]);

        $property = Property::create([
            ...$validated,
            'created_by' => auth()->id(),
            'is_active'  => $validated['is_active'] ?? true,
        ]);

        // Main display image
        if ($request->hasFile('display_image')) {
            $path = $request->file('display_image')->store('properties/' . $property->id, 'public');
            $property->update(['display_image' => $path]);
        }

        // Gallery
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $path = $file->store('properties/' . $property->id . '/gallery', 'public');
                PropertyGallery::create([
                    'property_id' => $property->id,
                    'created_by'  => auth()->id(),
                    'file_path'   => $path,
                    'file_name'   => $file->getClientOriginalName(),
                    'file_type'   => $file->getMimeType(),
                    'file_size'   => $file->getSize(),
                ]);
            }
        }

        // Amenities
        if (!empty($validated['amenities'])) {
            $property->amenities()->sync($validated['amenities']);
        }

        return redirect()->route('properties.index')
            ->with('success', 'Property created successfully!');
    }

    public function edit(Property $property)
    {
        $property->load(['amenities', 'gallery']);
      
        $types    = PropertyType::orderBy('name')->get();
        $villages = Village::orderBy('name')->get();
        $amenities = Amenity::with('propertyType')->orderBy('name')->get();

        return view('properties.edit', compact('property', 'types', 'villages', 'amenities'));
    }

    public function update(Request $request, Property $property)
    {
        $validated = $request->validate([
            'title'               => 'required|string|max:255',
            'type_id'             => 'required|exists:property_types,id',
            'owner_id'            => 'required|exists:users,id',
            'village_id'          => 'nullable|exists:villages,id',
            'location_description'=> 'nullable|string|max:500',
            'units'               => 'required|integer|min:1',
            'rooms'               => 'required|integer|min:1',
            'rent_fee'            => 'nullable|numeric|min:0',
            'fee_duration_days'   => 'required|integer|min:1',
            'description'         => 'nullable|string',
            'display_image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_active'           => 'boolean',
            'amenities'           => 'nullable|array',
            'amenities.*'         => 'exists:amenities,id',
            'gallery'             => 'nullable|array',
            'gallery.*'           => 'file|mimes:jpg,jpeg,png,webp,mp4,mov,avi|max:20480',
        ]);

        $property->update($validated);

        // Replace display image
        if ($request->hasFile('display_image')) {
            if ($property->display_image) Storage::disk('public')->delete($property->display_image);
            $path = $request->file('display_image')->store('properties/' . $property->id, 'public');
            $property->update(['display_image' => $path]);
        }

        // New gallery items
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $path = $file->store('properties/' . $property->id . '/gallery', 'public');
                PropertyGallery::create([
                    'property_id' => $property->id,
                    'created_by'  => auth()->id(),
                    'file_path'   => $path,
                    'file_name'   => $file->getClientOriginalName(),
                    'file_type'   => $file->getMimeType(),
                    'file_size'   => $file->getSize(),
                ]);
            }
        }

        // Amenities
        $property->amenities()->sync($validated['amenities'] ?? []);

        return redirect()->route('properties.index')
            ->with('success', 'Property updated successfully!');
    }

    public function toggleActive(Property $property)
    {
        $property->update(['is_active' => !$property->is_active]);
        $status = $property->is_active ? 'activated' : 'deactivated';

        if (request()->expectsJson()) {
            return response()->json(['message' => "Property {$status}."]);
        }
        return back()->with('success', "Property {$status} successfully.");
    }
}