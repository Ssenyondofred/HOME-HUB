@extends('layouts.base')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>{{ isset($property) ? 'Edit Property' : 'Create New Property' }}</h5>
        @if(isset($property))
            <span class="badge {{ $property->is_active ? 'bg-success' : 'bg-danger' }}">
                {{ $property->is_active ? 'Active' : 'Inactive' }}
            </span>
        @endif
    </div>

    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger mb-1">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <form id="propertyForm" method="POST" action="{{ isset($property) ? route('properties.update', $property) : route('properties.store') }}"
              enctype="multipart/form-data">
            @csrf
            @if(isset($property)) @method('PUT') @endif

            <!-- TABS -->
            <ul class="nav nav-tabs mb-4" id="propertyTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="basic-tab" data-bs-toggle="tab" data-bs-target="#basic" type="button" role="tab">Basic Info</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="location-tab" data-bs-toggle="tab" data-bs-target="#location" type="button" role="tab">Location & Pricing</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="amenities-tab" data-bs-toggle="tab" data-bs-target="#amenities" type="button" role="tab">Amenities</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="media-tab" data-bs-toggle="tab" data-bs-target="#media" type="button" role="tab">Media & Gallery</button>
                </li>
            </ul>

            <div class="tab-content" id="propertyTabContent">

                <!-- TAB 1: Basic Info -->
                <div class="tab-pane fade show active" id="basic" role="tabpanel">
                    <div class="row g-3">

                        <div class="col-md-12">
                            <label class="form-label">Property Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title', $property->title ?? '') }}" required placeholder="e.g. Luxury 3-Bedroom Apartment in Kololo">
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Property Type <span class="text-danger">*</span></label>
                            <select name="type_id" class="form-select @error('type_id') is-invalid @enderror" required>
                                <option value="">-- Select Type --</option>
                                @foreach($types as $type)
                                    <option value="{{ $type->id }}" {{ old('type_id', $property->type_id ?? '') == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('type_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Owner <span class="text-danger">*</span></label>
                            <select name="owner_id" class="form-select @error('owner_id') is-invalid @enderror" required>
                                <option value="">-- Select Owner --</option>
                                @foreach(\App\Models\User::where('is_active', true)->orderBy('first_name')->get() as $user)
                                    <option value="{{ $user->id }}" {{ old('owner_id', $property->owner_id ?? '') == $user->id ? 'selected' : '' }}>
                                        {{ $user->fullName() }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('owner_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Number of Units <span class="text-danger">*</span></label>
                            <input type="number" name="units" min="1" class="form-control @error('units') is-invalid @enderror"
                                   value="{{ old('units', $property->units ?? 1) }}" required>
                            @error('units') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>


                        <div class="col-md-6">
                            <label class="form-label">Number of Rooms <span class="text-danger">*</span></label>
                            <input type="number" name="rooms" min="1" class="form-control @error('rooms') is-invalid @enderror"
                                   value="{{ old('rooms', $property->rooms ?? 1) }}" required>
                            @error('rooms') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>


                        <div class="col-12">
                            <label class="form-label">Full Description</label>
                            <textarea name="description" rows="6" class="form-control @error('description') is-invalid @enderror">{{ old('description', $property->description ?? '') }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                    </div>
                </div>

                <!-- TAB 2: Location & Pricing -->
               <!-- TAB 2: Location & Pricing -->
                <div class="tab-pane fade" id="location" role="tabpanel">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Village / Area</label>
                            <select name="village_id" class="form-select @error('village_id') is-invalid @enderror">
                                <option value="">-- Select Village --</option>
                                @foreach($villages as $village)
                                    <option value="{{ $village->id }}" {{ old('village_id', $property->village_id ?? '') == $village->id ? 'selected' : '' }}>
                                        {{ $village->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('village_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Location Description / Landmarks</label>
                            <textarea name="location_description" rows="3" class="form-control @error('location_description') is-invalid @enderror"
                                    placeholder="e.g. 200m from Garden City Mall, off Yusuf Lule Road">{{ old('location_description', $property->location_description ?? '') }}</textarea>
                            @error('location_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Rent Fee</label>
                            <div class="input-group">
                                <span class="input-group-text">UGX</span>
                                <input type="number" name="rent_fee" step="0.01" min="0" class="form-control @error('rent_fee') is-invalid @enderror"
                                    value="{{ old('rent_fee', $property->rent_fee ?? '') }}">
                            </div>
                            @error('rent_fee') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Fee Duration <span class="text-danger">*</span></label>

                            <div class="input-group">
                                <select name="fee_duration_preset" id="feeDurationPreset" class="form-select @error('fee_duration_days') is-invalid @enderror" required>
                                    <option value="30"  {{ old('fee_duration_days', $property->fee_duration_days ?? 30) == 30  ? 'selected' : '' }}>Monthly (30 days)</option>
                                    <option value="90"  {{ old('fee_duration_days', $property->fee_duration_days ?? 30) == 90  ? 'selected' : '' }}>Quarterly (90 days)</option>
                                    <option value="180" {{ old('fee_duration_days', $property->fee_duration_days ?? 30) == 180 ? 'selected' : '' }}>Semi-Annual (180 days)</option>
                                    <option value="365" {{ old('fee_duration_days', $property->fee_duration_days ?? 30) == 365 ? 'selected' : '' }}>Yearly (365 days)</option>
                                    <option value="custom" {{ !in_array(old('fee_duration_days', $property->fee_duration_days ?? 30), [30,90,180,365]) ? 'selected' : '' }}>
                                        Custom
                                    </option>
                                </select>

                                <!-- Custom days input – hidden by default -->
                                <input type="number" name="fee_duration_days" id="customDays" min="1" step="1"
                                    class="form-control d-none @error('fee_duration_days') is-invalid @enderror"
                                    value="{{ old('fee_duration_days') ?: ($property->fee_duration_days ?? '') }}"
                                    placeholder="Enter days">
                            </div>

                            @error('fee_duration_days')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
</div>
                <!-- TAB 3: Amenities -->
                <div class="tab-pane fade" id="amenities" role="tabpanel">
                    <div id="amenities-container">
                        @foreach($amenities->groupBy(fn($a) => $a->property_type_id ?? 'general') as $groupKey => $groupAmenities)
                            <h6 class="mt-4 mb-3 border-bottom pb-2">
                                {{ $groupKey === 'general' ? 'General Amenities' : 'Specific to ' . ($groupAmenities->first()->propertyType?->name ?? 'Unknown Type') }}
                            </h6>
                            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
                                @foreach($groupAmenities as $amenity)
                                    <div class="col">
                                        <div class="form-check">
                                            <input class="form-check-input amenity-cb" type="checkbox"
                                                   name="amenities[]" value="{{ $amenity->id }}"
                                                   id="amenity_{{ $amenity->id }}"
                                                   {{ (isset($property) && $property->amenities->contains($amenity->id)) || in_array($amenity->id, old('amenities', [])) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="amenity_{{ $amenity->id }}">
                                                {{ $amenity->name }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                    @error('amenities') <div class="text-danger mt-3">{{ $message }}</div> @enderror
                </div>

                <!-- TAB 4: Media & Gallery -->
                <div class="tab-pane fade" id="media" role="tabpanel">
                    <div class="row g-4">

                        <!-- Main Display Image -->
                        <div class="col-12">
                            <label class="form-label">Main Display Image <span class="text-muted">(recommended 1200×800)</span></label>
                            <input type="file" name="display_image" class="form-control @error('display_image') is-invalid @enderror" accept="image/*">
                            @error('display_image') <div class="invalid-feedback">{{ $message }}</div> @enderror

                            @if(isset($property) && $property->display_image)
                                <div class="mt-3">
                                    <img src="{{ Storage::url($property->display_image) }}" alt="Current display image"
                                         class="img-thumbnail" style="max-height: 280px; object-fit: cover;">
                                </div>
                            @endif
                        </div>

                        <!-- Gallery Upload + Preview -->
                        <div class="col-12">
                            <label class="form-label">Gallery (Images & Videos) <span class="text-muted">— max 20MB per file</span></label>
                            <input type="file" id="galleryInput" name="gallery[]" multiple class="form-control" accept="image/jpeg,image/png,image/webp,video/mp4,video/quicktime,video/x-msvideo">

                            <!-- Live Preview Area -->
                            <div id="previewContainer" class="row g-3 mt-3"></div>
                        </div>

                        <!-- Existing Gallery -->
                        @if(isset($property) && $property->gallery->isNotEmpty())
                            <div class="col-12 mt-5">
                                <h6>Existing Media</h6>
                                <div class="row g-3">
                                    @foreach($property->gallery as $media)
                                        <div class="col-6 col-md-4 col-lg-3">
                                            <div class="position-relative border rounded overflow-hidden">
                                                @if($media->isImage())
                                                    <img src="{{ Storage::url($media->file_path) }}" class="img-fluid" style="height: 160px; object-fit: cover; width: 100%;">
                                                @else
                                                    <video src="{{ Storage::url($media->file_path) }}" controls class="img-fluid" style="height: 160px; object-fit: cover; width: 100%;"></video>
                                                @endif
                                                <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 remove-gallery-item"
                                                        data-id="{{ $media->id }}" title="Remove this media">
                                                    ×
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                    </div>
                </div>

            </div>

            <!-- Form Actions -->
            <div class="d-flex justify-content-end gap-3 mt-5">
                <a href="{{ route('properties.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                <button type="submit" class="btn btn-primary px-5">
                    {{ isset($property) ? 'Update Property' : 'Create Property' }}
                </button>
            </div>

        </form>
    </div>
</div>

<!-- JavaScript: Gallery Preview + Remove existing (basic) -->
<script>
// document.addEventListener('DOMContentLoaded', function () {


    // Fee duration: show/hide custom input
    const presetSelect = document.getElementById('feeDurationPreset');
    const customInput  = document.getElementById('customDays');

    function toggleCustomDays() {
        if (presetSelect.value === 'custom') {
            customInput.classList.remove('d-none');
            customInput.setAttribute('required', 'required');
            // Copy value to the real field if switching back
            presetSelect.form.querySelector('[name="fee_duration_days"]').value = customInput.value;
        } else {
            customInput.classList.add('d-none');
            customInput.removeAttribute('required');
            // When preset is selected → update the real hidden field
            presetSelect.form.querySelector('[name="fee_duration_days"]').value = presetSelect.value;
        }
    }

    // Initial check
    toggleCustomDays();

    // Listen for changes
    presetSelect.addEventListener('change', toggleCustomDays);
    customInput.addEventListener('input', function() {
        // Keep real field in sync
        this.form.querySelector('[name="fee_duration_days"]').value = this.value;
    });



    // Live preview for new gallery files
    const galleryInput = document.getElementById('galleryInput');
    const previewContainer = document.getElementById('previewContainer');

    galleryInput.addEventListener('change', function () {
        previewContainer.innerHTML = '';
        Array.from(this.files).forEach(file => {
            const col = document.createElement('div');
            col.className = 'col-6 col-md-4 col-lg-3';

            const wrapper = document.createElement('div');
            wrapper.className = 'position-relative border rounded overflow-hidden';

            if (file.type.startsWith('image/')) {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.className = 'img-fluid';
                img.style.height = '160px';
                img.style.objectFit = 'cover';
                img.style.width = '100%';
                wrapper.appendChild(img);
            } else if (file.type.startsWith('video/')) {
                const video = document.createElement('video');
                video.src = URL.createObjectURL(file);
                video.controls = true;
                video.className = 'img-fluid';
                video.style.height = '160px';
                video.style.objectFit = 'cover';
                video.style.width = '100%';
                wrapper.appendChild(video);
            }

            col.appendChild(wrapper);
            previewContainer.appendChild(col);
        });
    });

    // Optional: basic remove existing gallery item (refresh page after delete)
    document.querySelectorAll('.remove-gallery-item').forEach(btn => {
        btn.addEventListener('click', function () {
            if (!confirm('Remove this media permanently?')) return;
            const id = this.dataset.id;
            // You can make this AJAX later → for now just alert
            alert(`Remove media ID ${id} — implement AJAX delete here if needed.`);
            // Example AJAX (uncomment when ready):
            /*
            fetch(`/property-gallery/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            }).then(() => location.reload());
            */
        });
    });

// });
</script>
@endsection