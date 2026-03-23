<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5><?php echo e(isset($property) ? 'Edit Property' : 'Create New Property'); ?></h5>
        <?php if(isset($property)): ?>
            <span class="badge <?php echo e($property->is_active ? 'bg-success' : 'bg-danger'); ?>">
                <?php echo e($property->is_active ? 'Active' : 'Inactive'); ?>

            </span>
        <?php endif; ?>
    </div>

    <div class="card-body">

        <?php if($errors->any()): ?>
            <div class="alert alert-danger mb-1">
                <ul class="mb-0">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>


        <form id="propertyForm" method="POST" action="<?php echo e(isset($property) ? route('properties.update', $property) : route('properties.store')); ?>"
              enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php if(isset($property)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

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
                            <input type="text" name="title" class="form-control <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   value="<?php echo e(old('title', $property->title ?? '')); ?>" required placeholder="e.g. Luxury 3-Bedroom Apartment in Kololo">
                            <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Property Type <span class="text-danger">*</span></label>
                            <select name="type_id" class="form-select <?php $__errorArgs = ['type_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                <option value="">-- Select Type --</option>
                                <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($type->id); ?>" <?php echo e(old('type_id', $property->type_id ?? '') == $type->id ? 'selected' : ''); ?>>
                                        <?php echo e($type->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['type_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Owner <span class="text-danger">*</span></label>
                            <select name="owner_id" class="form-select <?php $__errorArgs = ['owner_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                <option value="">-- Select Owner --</option>
                                <?php $__currentLoopData = \App\Models\User::where('is_active', true)->orderBy('first_name')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($user->id); ?>" <?php echo e(old('owner_id', $property->owner_id ?? '') == $user->id ? 'selected' : ''); ?>>
                                        <?php echo e($user->fullName()); ?> (<?php echo e($user->email); ?>)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['owner_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Number of Units <span class="text-danger">*</span></label>
                            <input type="number" name="units" min="1" class="form-control <?php $__errorArgs = ['units'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   value="<?php echo e(old('units', $property->units ?? 1)); ?>" required>
                            <?php $__errorArgs = ['units'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>


                        <div class="col-md-6">
                            <label class="form-label">Number of Rooms <span class="text-danger">*</span></label>
                            <input type="number" name="rooms" min="1" class="form-control <?php $__errorArgs = ['rooms'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   value="<?php echo e(old('rooms', $property->rooms ?? 1)); ?>" required>
                            <?php $__errorArgs = ['rooms'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>


                        <div class="col-12">
                            <label class="form-label">Full Description</label>
                            <textarea name="description" rows="6" class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('description', $property->description ?? '')); ?></textarea>
                            <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                    </div>
                </div>

                <!-- TAB 2: Location & Pricing -->
               <!-- TAB 2: Location & Pricing -->
                <div class="tab-pane fade" id="location" role="tabpanel">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Village / Area</label>
                            <select name="village_id" class="form-select <?php $__errorArgs = ['village_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <option value="">-- Select Village --</option>
                                <?php $__currentLoopData = $villages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $village): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($village->id); ?>" <?php echo e(old('village_id', $property->village_id ?? '') == $village->id ? 'selected' : ''); ?>>
                                        <?php echo e($village->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['village_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Location Description / Landmarks</label>
                            <textarea name="location_description" rows="3" class="form-control <?php $__errorArgs = ['location_description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    placeholder="e.g. 200m from Garden City Mall, off Yusuf Lule Road"><?php echo e(old('location_description', $property->location_description ?? '')); ?></textarea>
                            <?php $__errorArgs = ['location_description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Rent Fee</label>
                            <div class="input-group">
                                <span class="input-group-text">UGX</span>
                                <input type="number" name="rent_fee" step="0.01" min="0" class="form-control <?php $__errorArgs = ['rent_fee'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    value="<?php echo e(old('rent_fee', $property->rent_fee ?? '')); ?>">
                            </div>
                            <?php $__errorArgs = ['rent_fee'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Fee Duration <span class="text-danger">*</span></label>

                            <div class="input-group">
                                <select name="fee_duration_preset" id="feeDurationPreset" class="form-select <?php $__errorArgs = ['fee_duration_days'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                    <option value="30"  <?php echo e(old('fee_duration_days', $property->fee_duration_days ?? 30) == 30  ? 'selected' : ''); ?>>Monthly (30 days)</option>
                                    <option value="90"  <?php echo e(old('fee_duration_days', $property->fee_duration_days ?? 30) == 90  ? 'selected' : ''); ?>>Quarterly (90 days)</option>
                                    <option value="180" <?php echo e(old('fee_duration_days', $property->fee_duration_days ?? 30) == 180 ? 'selected' : ''); ?>>Semi-Annual (180 days)</option>
                                    <option value="365" <?php echo e(old('fee_duration_days', $property->fee_duration_days ?? 30) == 365 ? 'selected' : ''); ?>>Yearly (365 days)</option>
                                    <option value="custom" <?php echo e(!in_array(old('fee_duration_days', $property->fee_duration_days ?? 30), [30,90,180,365]) ? 'selected' : ''); ?>>
                                        Custom
                                    </option>
                                </select>

                                <!-- Custom days input – hidden by default -->
                                <input type="number" name="fee_duration_days" id="customDays" min="1" step="1"
                                    class="form-control d-none <?php $__errorArgs = ['fee_duration_days'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    value="<?php echo e(old('fee_duration_days') ?: ($property->fee_duration_days ?? '')); ?>"
                                    placeholder="Enter days">
                            </div>

                            <?php $__errorArgs = ['fee_duration_days'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                    </div>
</div>
                <!-- TAB 3: Amenities -->
                <div class="tab-pane fade" id="amenities" role="tabpanel">
                    <div id="amenities-container">
                        <?php $__currentLoopData = $amenities->groupBy(fn($a) => $a->property_type_id ?? 'general'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupKey => $groupAmenities): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <h6 class="mt-4 mb-3 border-bottom pb-2">
                                <?php echo e($groupKey === 'general' ? 'General Amenities' : 'Specific to ' . ($groupAmenities->first()->propertyType?->name ?? 'Unknown Type')); ?>

                            </h6>
                            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
                                <?php $__currentLoopData = $groupAmenities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $amenity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col">
                                        <div class="form-check">
                                            <input class="form-check-input amenity-cb" type="checkbox"
                                                   name="amenities[]" value="<?php echo e($amenity->id); ?>"
                                                   id="amenity_<?php echo e($amenity->id); ?>"
                                                   <?php echo e((isset($property) && $property->amenities->contains($amenity->id)) || in_array($amenity->id, old('amenities', [])) ? 'checked' : ''); ?>>
                                            <label class="form-check-label" for="amenity_<?php echo e($amenity->id); ?>">
                                                <?php echo e($amenity->name); ?>

                                            </label>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php $__errorArgs = ['amenities'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger mt-3"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- TAB 4: Media & Gallery -->
                <div class="tab-pane fade" id="media" role="tabpanel">
                    <div class="row g-4">

                        <!-- Main Display Image -->
                        <div class="col-12">
                            <label class="form-label">Main Display Image <span class="text-muted">(recommended 1200×800)</span></label>
                            <input type="file" name="display_image" class="form-control <?php $__errorArgs = ['display_image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" accept="image/*">
                            <?php $__errorArgs = ['display_image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                            <?php if(isset($property) && $property->display_image): ?>
                                <div class="mt-3">
                                    <img src="<?php echo e(Storage::url($property->display_image)); ?>" alt="Current display image"
                                         class="img-thumbnail" style="max-height: 280px; object-fit: cover;">
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Gallery Upload + Preview -->
                        <div class="col-12">
                            <label class="form-label">Gallery (Images & Videos) <span class="text-muted">— max 20MB per file</span></label>
                            <input type="file" id="galleryInput" name="gallery[]" multiple class="form-control" accept="image/jpeg,image/png,image/webp,video/mp4,video/quicktime,video/x-msvideo">

                            <!-- Live Preview Area -->
                            <div id="previewContainer" class="row g-3 mt-3"></div>
                        </div>

                        <!-- Existing Gallery -->
                        <?php if(isset($property) && $property->gallery->isNotEmpty()): ?>
                            <div class="col-12 mt-5">
                                <h6>Existing Media</h6>
                                <div class="row g-3">
                                    <?php $__currentLoopData = $property->gallery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $media): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-6 col-md-4 col-lg-3">
                                            <div class="position-relative border rounded overflow-hidden">
                                                <?php if($media->isImage()): ?>
                                                    <img src="<?php echo e(Storage::url($media->file_path)); ?>" class="img-fluid" style="height: 160px; object-fit: cover; width: 100%;">
                                                <?php else: ?>
                                                    <video src="<?php echo e(Storage::url($media->file_path)); ?>" controls class="img-fluid" style="height: 160px; object-fit: cover; width: 100%;"></video>
                                                <?php endif; ?>
                                                <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 remove-gallery-item"
                                                        data-id="<?php echo e($media->id); ?>" title="Remove this media">
                                                    ×
                                                </button>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>

            </div>

            <!-- Form Actions -->
            <div class="d-flex justify-content-end gap-3 mt-5">
                <a href="<?php echo e(route('properties.index')); ?>" class="btn btn-outline-secondary px-4">Cancel</a>
                <button type="submit" class="btn btn-primary px-5">
                    <?php echo e(isset($property) ? 'Update Property' : 'Create Property'); ?>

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
                headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' }
            }).then(() => location.reload());
            */
        });
    });

// });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\homehub\resources\views/properties/edit.blade.php ENDPATH**/ ?>