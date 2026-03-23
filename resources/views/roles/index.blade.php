@extends('layouts.base')
@push('styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Roles</h5>
        @can('create-roles')
        <a href="{{ route('roles.create') }}" class="btn btn-primary">Add Role</a>
        @endcan
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle table-sm">
                <thead>
                     <tr class="bg-success">
                        <th>Name</th>
                        <th>Permissions</th>
                        <th>Users</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($roles as $role)
                    <tr>
                        <td>{{ $role->name }}</td>
                        <td>{{ $role->permissions_count }}</td>
                        <td>{{ $role->users_count }}</td>
                        <td class="text-end">
                            @can('edit-roles')
                            <a href="{{ route('roles.edit', $role) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            @endcan

                            @can('delete-roles')
                            @if($role->users_count === 0)
                            <button class="btn btn-sm btn-outline-danger delete-role"
                                    data-id="{{ $role->id }}"
                                    data-name="{{ $role->name }}">
                                Delete
                            </button>
                            @else
                            <span class="badge bg-secondary">In use</span>
                            @endif
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center py-4">No roles found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>

    document.querySelectorAll('.delete-role').forEach(btn => {
        btn.addEventListener('click', async function() {
            const id   = this.dataset.id;
            const name = this.dataset.name || 'this role';

            if (!confirm(`Are you sure you want to delete role "${name}"?\n\nThis action cannot be undone.`)) {
                return;
            }

            const token = document.querySelector('meta[name="csrf-token"]')?.content;

            try {
                const res = await fetch(`/roles/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                    }
                });

                const data = await res.json();

                if (res.ok) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert(data.message || 'Failed to delete role');
                }
            } catch (err) {
                alert('Network error');
            }
        });
    });

</script>
@endsection