@extends('layouts.base')
@push('styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5>Properties</h5>
        @can('create-properties')
        <a href="{{ route('properties.create') }}" class="btn btn-primary">Add New Property</a>
        @endcan
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-sm">
                <thead>
                    <tr class="bg-success">
                        <th>Title</th>
                        <th>Type</th>
                         <th>Rooms</th>
                          <th>Units</th>
                        <th>Rent</th>
                        
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($properties as $p)
                    <tr>
                        <td>{{ $p->title }}</td>
                        <td>{{ $p->type->name }}</td>
                         <td>{{ $p->units }}</td>
                         <td>{{ $p->rooms }}</td>
                        <td>{{ number_format($p->rent_fee ?? 0) }} / {{ $p->fee_duration_days }} days</td>
                        <td>
                            @if($p->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('properties.edit', $p) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <button class="btn btn-sm {{ $p->is_active ? 'btn-outline-danger' : 'btn-outline-success' }} toggle-btn"
                                    data-id="{{ $p->id }}">
                                {{ $p->is_active ? 'Deactivate' : 'Activate' }}
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center">No properties yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;


document.querySelectorAll('.toggle-btn').forEach(btn => {
    btn.addEventListener('click', async () => {
        if (!confirm('Change status?')) return;
        const id = btn.dataset.id;
        const res = await fetch(`/properties/${id}/toggle`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken }
        });
        if (res.ok) location.reload();
    });
});
</script>
@endsection