@extends('layouts.base')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>Create Amenity</h5>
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
            
        <form method="POST" action="{{ route('amenities.store') }}">
            @csrf

            <div class="mb-4">
                <label class="form-label">Amenity Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" required placeholder="e.g. Swimming Pool, 24/7 Security">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Description</label>
                <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Specific to Property Type (optional)</label>
                <select name="property_type_id" class="form-select">
                    <option value="">— General (applies to all types) —</option>
                    @foreach($propertyTypes as $type)
                        <option value="{{ $type->id }}" {{ old('property_type_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="text-end">
                <a href="{{ route('amenities.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Create Amenity</button>
            </div>
        </form>
    </div>
</div>
@endsection