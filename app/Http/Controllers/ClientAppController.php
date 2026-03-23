<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\PropertyType;
use App\Models\Village;
use App\Models\District; // assuming you have District model
use App\Models\Amenity;
use App\Helpers\HashId;

class ClientAppController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::query()
            ->where('is_active', true)
            ->with(['type', 'village.district', 'amenities']);

        // 1. Filter by Property Type (from navbar click or filter)
        if ($request->filled('type')) {
            $query->where('type_id', $request->type);
        }

        // 2. Keyword search (title, description, location)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location_description', 'like', "%{$search}%");
            });
        }

        // 3. District filter (shows villages under it)
        if ($request->filled('district')) {
            $query->whereHas('village', function ($q) use ($request) {
                $q->where('district_id', $request->district);
            });
        }

        // 4. Village filter
        if ($request->filled('village')) {
            $query->where('village_id', $request->village);
        }

        // 5. Price range filter (in UGX)
        if ($request->filled('min_price') || $request->filled('max_price')) {
            $min = $request->min_price ?? 0;
            $max = $request->max_price ?? 999999999;
            $query->whereBetween('rent_fee', [$min, $max]);
        }

        // 6. Amenities (facilities) filter – multiple selection
        if ($request->filled('amenities')) {
            $amenityIds = array_filter($request->amenities);
            if (!empty($amenityIds)) {
                $query->whereHas('amenities', function ($q) use ($amenityIds) {
                    $q->whereIn('amenities.id', $amenityIds);
                });
            }
        }

        // Pagination – 12 per page
        $properties = $query->latest()->paginate(12)->withQueryString();

        // Data for filters
        $types       = PropertyType::orderBy('name')->get();
        $districts   = District::orderBy('name')->get();
        $villages    = Village::orderBy('name')->get();
        $amenities   = Amenity::orderBy('name')->get();

        return view('app.index', compact(
            'properties',
            'types',
            'districts',
            'villages',
            'amenities'
        ));
    }



   public function show($hash)
    {
        // Decrypt hash to real ID
        $id = HashId::decode($hash);

        $property = Property::findOrFail($id);

        // Eager load relations
        $property->load([
            'type',
            'village.district',
            'owner',
            'amenities',
            'gallery',
            'creator',
        ]);

        // Related properties (same type, exclude current, active only)
        $related = Property::where('type_id', $property->type_id)
            ->where('id', '!=', $property->id)
            ->where('is_active', true)
            ->latest()
            ->take(4)
            ->get();

        return view('app.property.show', compact('property', 'related', 'hash'));
    }

}