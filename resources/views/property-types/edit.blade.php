@extends('layouts.base')

@section('content')
<div class="card">

      @if ($errors->any())
                <div class="alert alert-danger mb-2">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            
    <div class="card-header">
        <h5>Edit Property Type: {{ $propertyType->name }}</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('property-types.update', $propertyType) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label">Type Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $propertyType->name) }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Description</label>
                <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror">
{{ old('description', $propertyType->description) }}
                </textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="text-end">
                <a href="{{ route('property-types.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection