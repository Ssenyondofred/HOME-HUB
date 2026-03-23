<?php

namespace App\Http\Controllers;

use App\Models\PropertyType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PropertyTypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:show-property-types',   ['only' => ['index', 'show']]);
        $this->middleware('permission:create-property-types', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-property-types',   ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete-property-types', ['only' => ['destroy']]);
    }

    public function index()
    {
        $types = PropertyType::with('creator')->latest()->get();
        return view('property-types.index', compact('types'));
    }

    public function create()
    {
        return view('property-types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100|unique:property_types,name',
            'description' => 'nullable|string|max:1000',
        ]);

        PropertyType::create([
            'name'        => $validated['name'],
            'description' => $validated['description'],
            'created_by'  => auth()->id(),
        ]);

        return redirect()->route('property-types.index')
            ->with('success', 'Property type created successfully.');
    }

    public function edit(PropertyType $propertyType)
    {
        return view('property-types.edit', compact('propertyType'));
    }

    public function update(Request $request, PropertyType $propertyType)
    {
        $validated = $request->validate([
            'name'        => [
                'required',
                'string',
                'max:100',
                Rule::unique('property_types')->ignore($propertyType->id),
            ],
            'description' => 'nullable|string|max:1000',
        ]);

        $propertyType->update($validated);

        return redirect()->route('property-types.index')
            ->with('success', 'Property type updated successfully.');
    }

    public function destroy(PropertyType $propertyType)
    {
        // Optional: prevent deletion if used in properties
        if ($propertyType->properties()->exists()) {
            return back()->with('error', 'Cannot delete type that is assigned to properties.');
        }

        $propertyType->delete();

        return redirect()->route('property-types.index')
            ->with('success', 'Property type deleted successfully.');
    }
}