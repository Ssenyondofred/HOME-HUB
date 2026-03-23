@extends('layouts.base')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Property Types</h5>
        @can('create-property-types')
        <a href="{{ route('property-types.create') }}" class="btn btn-primary">
            <i data-lucide="plus"></i> Add New Type
        </a>
        @endcan
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle table-sm">
                <thead>
                     <tr class="bg-success">
                        <th>Name</th>
                        <th>Description</th>
                        <th>Created By</th>
                        <th>Created At</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($types as $type)
                    <tr>
                        <td>{{ $type->name }}</td>
                        <td>{{ Str::limit($type->description ?? '-', 60) }}</td>
                        <td>{{ $type->created_by_name }}</td>
                        <td>{{ $type->created_at->format('d M Y') }}</td>
                        <td class="text-end">
                            @can('edit-property-types')
                            <a href="{{ route('property-types.edit', $type) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            @endcan

                            @can('delete-property-types')
                            <form action="{{ route('property-types.destroy', $type) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Delete {{ $type->name }}? This cannot be undone.')">
                                    Delete
                                </button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">No property types found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection