@extends('layouts.base')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Amenities</h5>
        @can('create-amenities')
        <a href="{{ route('amenities.create') }}" class="btn btn-primary">Add Amenity</a>
        @endcan
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle table-sm">
                <thead>
                      <tr class="bg-success">
                        <th>Name</th>
                        <th>Description</th>
                        <th>Property Type</th>
                        <th>Used In Properties</th>
                        <th>Created By</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($amenities as $amenity)
                    <tr>
                        <td>{{ $amenity->name }}</td>
                        <td>{{ Str::limit($amenity->description ?? '—', 60) }}</td>
                        <td>
                            {{ $amenity->propertyType?->name ?? 'General' }}
                        </td>
                        <td>{{ $amenity->properties_count }}</td>
                        <td>{{ $amenity->creator?->fullName() ?? '—' }}</td>
                        <td class="text-end">
                            @can('edit-amenities')
                            <a href="{{ route('amenities.edit', $amenity) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            @endcan

                            @can('delete-amenities')
                            @if($amenity->properties_count === 0)
                            <form action="{{ route('amenities.destroy', $amenity) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Delete {{ addslashes($amenity->name) }}?')">
                                    Delete
                                </button>
                            </form>
                            @else
                            <span class="badge bg-secondary">In use</span>
                            @endif
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-4">No amenities found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection