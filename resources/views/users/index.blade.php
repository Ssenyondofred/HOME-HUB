@extends('layouts.base')
@push('styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Users</h5>
        @can('create-users')
        <a href="{{ route('users.create') }}" class="btn btn-primary">Add User</a>
        @endcan
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle table-sm">
                <thead>
                   <tr class="bg-success">
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role(s)</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->fullName() }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone }}</td>
                        <td>
                            @foreach($user->roles as $role)
                            <span class="badge bg-info">{{ $role->name }}</span>
                            @endforeach
                            @if($user->roles->isEmpty())
                            <span class="badge bg-secondary">—</span>
                            @endif
                        </td>
                        <td>{!! $user->statusBadge() !!}</td>
                        <td class="text-end">
                            <!-- Inside the actions <td> -->
                            @can('edit-users')  <!-- or create a separate 'deactivate-users' permission if you want -->
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary">Edit</a>

                                <button class="btn btn-sm toggle-status {{ $user->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                        data-id="{{ $user->id }}"
                                        data-name="{{ $user->fullName() }}"
                                        data-current="{{ $user->is_active ? 'active' : 'inactive' }}">
                                    {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">No users found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Delete confirmation script -->
<script>

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    if (!csrfToken) {
        console.error('CSRF token missing');
        // You can show alert here if critical
    }

    document.querySelectorAll('.toggle-status').forEach(button => {
        button.addEventListener('click', async function () {
            const userId   = this.dataset.id;
            const userName = this.dataset.name || 'this user';
            const current  = this.dataset.current;

            const actionWord = current === 'active' ? 'deactivate' : 'activate';

            if (!confirm(`Are you sure you want to ${actionWord} ${userName}?`)) {
                return;
            }

            try {
                const response = await fetch(`/users/${userId}/toggle-status`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                });

                const data = await response.json();

                if (response.ok) {
                    alert(data.message || `User ${actionWord}d successfully`);
                    location.reload();  // or update row dynamically (see bonus below)
                } else {
                    alert(data.message || 'Failed to update status');
                }
            } catch (error) {
                console.error('Toggle error:', error);
                alert('Network error – please try again');
            }
        });
    });

</script>

@endsection