<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Spatie\Permission\Models\Role;
use App\Models\Property;
use App\Models\PropertyType;
use App\Models\Amenity;
use App\Models\PropertyGallery;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Basic counts
        $stats = [
            'total_users'       => User::count(),
            'active_users'      => User::where('is_active', true)->count(),
            'total_roles'       => Role::count(),
            'total_properties'  => Property::count(),
            'active_properties' => Property::where('is_active', true)->count(),
            'total_types'       => PropertyType::count(),
            'total_amenities'   => Amenity::count(),
            'total_gallery_items' => PropertyGallery::count(),
        ];

        // Recent activity (last 30 days)
        $recent = [
            'new_properties'    => Property::where('created_at', '>=', Carbon::today()->subDays(30))->count(),
            'new_users'         => User::where('created_at', '>=', Carbon::today()->subDays(30))->count(),
            'new_amenities'     => Amenity::where('created_at', '>=', Carbon::today()->subDays(30))->count(),
        ];

        // Property status breakdown
        $propertyStatus = [
            'active'   => $stats['active_properties'],
            'inactive' => $stats['total_properties'] - $stats['active_properties'],
        ];

        // Top property types by count
        $topTypes = PropertyType::withCount('properties')
            ->orderByDesc('properties_count')
            ->take(5)
            ->get();

        // Properties by rent range (simple bucketing)
       $rentRanges = Property::whereNotNull('rent_fee')->selectRaw("
    CASE
        WHEN rent_fee IS NULL OR rent_fee = 0 THEN 'No Rent'
        WHEN rent_fee <= 1000000 THEN '< 1M'
        WHEN rent_fee <= 3000000 THEN '1M - 3M'
        WHEN rent_fee <= 7000000 THEN '3M - 7M'
        ELSE '> 7M'
    END as `range`,
    COUNT(*) as count
")
->groupByRaw("
    CASE
        WHEN rent_fee IS NULL OR rent_fee = 0 THEN 'No Rent'
        WHEN rent_fee <= 1000000 THEN '< 1M'
        WHEN rent_fee <= 3000000 THEN '1M - 3M'
        WHEN rent_fee <= 7000000 THEN '3M - 7M'
        ELSE '> 7M'
    END
")
->groupBy('rent_fee')
->pluck('count', 'range')
->toArray();


$topOwners = Property::select('owner_id', \DB::raw('count(*) as property_count'))
    ->with('owner:id,first_name,last_name') // only load needed user fields
    ->groupBy('owner_id')
    ->orderByDesc('property_count')
    ->take(8)
    ->get()
    ->map(function ($item) {
        return [
            'name'  => $item->owner ? $item->owner->fullName() : 'Unknown',
            'count' => $item->property_count,
        ];
    });

// User Status (Active vs Inactive)
$userStatus = [
    'active'   => $stats['active_users'],
    'inactive' => $stats['total_users'] - $stats['active_users'],
];

// Users by Role (top roles by member count)
$usersByRole = Role::withCount('users')
    ->orderByDesc('users_count')
    ->take(8)
    ->get()
    ->map(function ($role) {
        return [
            'name'  => $role->name,
            'count' => $role->users_count,
        ];
    });

        return view('home', compact(
    'stats',
    'recent',
    'propertyStatus',
    'topTypes',
    'rentRanges',
    'topOwners',
    'userStatus',
    'usersByRole'
));
    }
}