@extends('layouts.base')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>Edit Role: {{ $role->name }}</h5>
    </div>

    <div class="card-body">

         @if ($errors->any())
                <div class="alert alert-danger mb-2">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
        <form method="POST" action="{{ route('roles.update', $role) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label fw-bold">Role Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $role->name) }}" required autofocus>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Permissions <span class="text-danger">*</span></label>

                <div class="row row-cols-1 row-cols-md-3 g-3">
                    @foreach($permissions as $permission)
                        <div class="col">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox"
                                       name="permissions[]" value="{{ $permission->id }}"
                                       id="perm_{{ $permission->id }}"
                                       {{ $role->hasPermissionTo($permission->name) || (old('permissions') && in_array($permission->id, old('permissions'))) ? 'checked' : '' }}
                                       >
                                <label class="form-check-label" for="perm_{{ $permission->id }}">
                                    {{ $permission->name }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>

                @error('permissions')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror
            </div>

            <div class="text-end mt-4">
                <a href="{{ route('roles.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection