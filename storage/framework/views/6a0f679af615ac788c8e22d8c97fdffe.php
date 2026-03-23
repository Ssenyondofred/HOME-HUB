<?php $__env->startSection('page', 'Properties'); ?>

<?php $__env->startSection('content'); ?>

<section class="grey-blue-bg small-padding" id="sec1">
    <form method="GET" action="<?php echo e(route('app.index')); ?>" class="main-search-form">
    <div class="container">
        <div class="row">
            <!-- listing -->
            <div class="col-md-12">

                <div class="mobile-list-controls fl-wrap mar-bot-cont">
                    <div class="mlc show-list-wrap-search fl-wrap"><i class="fal fa-filter"></i> Filter</div>
                </div>

                <!-- list-wrap-search -->
                <div class="list-wrap-search lisfw fl-wrap lws_mobile">
                    <div class="container">
                        <div class="row">

                            <!-- Property Type -->
                            <div class="col-md-3">
                                <div class="col-list-search-input-item in-loc-dec fl-wrap not-vis-arrow">
                                    <label>Property Type</label>
                                    <div class="listsearch-input-item">
                                        <select name="type" class="chosen-select" data-placeholder="All Types">
                                            <option value="">All Types</option>
                                            <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($type->id); ?>" <?php echo e(request('type') == $type->id ? 'selected' : ''); ?>>
                                                    <?php echo e($type->name); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- District -->
                            <div class="col-md-3">
                                <div class="col-list-search-input-item fl-wrap location autocomplete-container">
                                    <label>District / Location</label>
                                    <span class="header-search-input-item-icon"><i class="fal fa-map-marker-alt"></i></span>
                                    <select name="district" class="chosen-select" id="districtSelect">
                                        <option value="">All Districts</option>
                                        <?php $__currentLoopData = $districts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $district): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($district->id); ?>" <?php echo e(request('district') == $district->id ? 'selected' : ''); ?>>
                                                <?php echo e($district->name); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Village -->
                            <div class="col-md-3">
                                <div class="col-list-search-input-item in-loc-dec date-container fl-wrap">
                                    <label>Village / Area</label>
                                    <span class="header-search-input-item-icon"><i class="fal fa-location-dot"></i></span>
                                    <select name="village" class="chosen-select" id="villageSelect">
                                        <option value="">All Villages</option>
                                        <?php $__currentLoopData = $villages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $village): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($village->id); ?>" 
                                                    data-district="<?php echo e($village->district_id); ?>"
                                                    <?php echo e(request('village') == $village->id ? 'selected' : ''); ?>>
                                                <?php echo e($village->name); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Village -->
                            <div class="col-md-3">
                                <div class="col-list-search-input-item  date-container fl-wrap">
                                    <label>Key words</label>
                                    <span class="header-search-input-item-icon"><i class="fal fa-location-dot"></i></span>
                                     <input type="text" name="search" class="form-control" 
                                                       placeholder="Search properties..." value="<?php echo e(request('search')); ?>">
                                </div>
                            </div>


                        </div>

                        <div class="row " style="margin-top: 10px;">
                            <div class="col-md-3">
                                <div class="col-list-search-input-item  date-container fl-wrap">
                                    <label>Rooms</label>
                                    <span class="header-search-input-item-icon"><i class="fal fa-location-dot"></i></span>
                                     <input type="text" name="rooms" class="form-control" 
                                                       placeholder="Rooms " value="<?php echo e(request('rooms')); ?>">
                                </div>
                            </div>


                             <div class="col-md-3">
                                <div class="col-list-search-input-item  date-container fl-wrap">
                                    <label>Units</label>
                                    <span class="header-search-input-item-icon"><i class="fal fa-location-dot"></i></span>
                                     <input type="text" name="units" class="form-control" 
                                                       placeholder="Units " value="<?php echo e(request('units')); ?>">
                                </div>
                            </div>


                            <div class="col-md-3">
                                <div class="col-list-search-input-item  date-container fl-wrap">
                                    <label>Min Price</label>
                                    <span class="header-search-input-item-icon"><i class="fal fa-location-dot"></i></span>
                                     <input type="text" name="min_price" class="form-control" 
                                                       placeholder="Ugx.. "  id="minPrice" value="<?php echo e(request('min_price')); ?>">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="col-list-search-input-item  date-container fl-wrap">
                                    <label>Max Price</label>
                                    <span class="header-search-input-item-icon"><i class="fal fa-location-dot"></i></span>
                                     <input type="text" name="max_price" class="form-control" 
                                                       placeholder="Ugx.. "  id="maxPrice"  value="<?php echo e(request('max_price')); ?>">
                                </div>
                            </div>
                               
                                <div class="search-input-item small-input "  style="width: 100%">
                                        <div class="col-list-search-input-item fl-wrap" >
                                            <button class="header-search-button"  onclick="window.location.href='<?php echo e(route('properties.index')); ?>?filter=1'">
                                                Apply & Search <i class="far fa-search"></i>
                                            </button>
                                        </div>
                                    </div>
                              

                        </div>


                        <div class="search-opt-wrap fl-wrap">
                            <div class="search-opt-wrap-container">
                                <!-- Search Button -->
                                

                                <!-- hidden-listing-filter (More Options) -->
                                <div class="hidden-listing-filter fl-wrap">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="col-list-search-input-item fl-wrap">
                                                <h4>Review Score</h4>
                                                <div class="search-opt-container fl-wrap">
                                                    <ul class="fl-wrap filter-tags">
                                                        <li class="five-star-rating">
                                                            <input id="check-five" type="checkbox" name="rating[]" value="5">
                                                            <label for="check-five"><span class="listing-rating card-popup-rainingvis" data-starrating2="5"><span>5 Stars</span></span></label>
                                                        </li>
                                                        <li class="four-star-rating">
                                                            <input id="check-four" type="checkbox" name="rating[]" value="4">
                                                            <label for="check-four"><span class="listing-rating card-popup-rainingvis" data-starrating2="4"><span>4 Stars</span></span></label>
                                                        </li>
                                                        <li class="three-star-rating">
                                                            <input id="check-three" type="checkbox" name="rating[]" value="3">
                                                            <label for="check-three"><span class="listing-rating card-popup-rainingvis" data-starrating2="3"><span>3 Stars</span></span></label>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="col-list-search-input-item fl-wrap">
                                                <h4>Amenities / Facilities</h4>
                                                <div class="search-opt-container fl-wrap">
                                                    <ul class="fl-wrap filter-tags half-tags">
                                                        <?php $__currentLoopData = $amenities->take(8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $amenity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <li>
                                                                <input id="amenity-<?php echo e($amenity->id); ?>" type="checkbox" 
                                                                       name="amenities[]" value="<?php echo e($amenity->id); ?>"
                                                                       <?php echo e(in_array($amenity->id, request('amenities', [])) ? 'checked' : ''); ?>>
                                                                <label for="amenity-<?php echo e($amenity->id); ?>"><?php echo e($amenity->name); ?></label>
                                                            </li>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- hidden-listing-filter end -->

                                <div class="show-more-filters act-hiddenpanel color3-bg">
                                    <i class="fal fa-plus"></i><span>More options</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--list-wrap-search end -->

                <!--col-list-wrap -->
                <div class="col-list-wrap fw-col-list-wrap">
                    <!-- list-main-wrap-->
                    <div class="list-main-wrap fl-wrap card-listing">

                        <!-- list-main-wrap-opt -->
                        <div class="list-main-wrap-opt fl-wrap">
                            <div class="list-main-wrap-title fl-wrap col-title">
                                <h2>Results For : <span><?php echo e($properties->total()); ?> Properties</span></h2>
                                <?php if(request('type') && $types->find(request('type'))): ?>
                                    <small>in <?php echo e($types->find(request('type'))->name); ?></small>
                                <?php endif; ?>
                            </div>

                            <!-- price-opt -->
                            <div class="price-opt">
                                <span class="price-opt-title">Sort results by:</span>
                                <div class="listsearch-input-item">
                                    <select name="sort" class="chosen-select no-search-select">
                                        <option value="">Popularity</option>
                                        <option value="price_asc" <?php echo e(request('sort') == 'price_asc' ? 'selected' : ''); ?>>Price: low to high</option>
                                        <option value="price_desc" <?php echo e(request('sort') == 'price_desc' ? 'selected' : ''); ?>>Price: high to low</option>
                                        <option value="newest" <?php echo e(request('sort') == 'newest' ? 'selected' : ''); ?>>Newest First</option>
                                    </select>
                                </div>
                            </div>
                            <!-- price-opt end-->

                            <!-- grid-opt -->
                            <div class="grid-opt">
                                <ul>
                                    <li><span class="two-col-grid act-grid-opt"><i class="fas fa-th-large"></i></span></li>
                                    <li><span class="one-col-grid"><i class="fas fa-bars"></i></span></li>
                                </ul>
                            </div>
                            <!-- grid-opt end -->
                        </div>
                        <!-- list-main-wrap-opt end-->

                        <!-- listing-item-container -->
                        <div class="listing-item-container init-grid-items fl-wrap three-columns-grid">
                            <?php $__empty_1 = true; $__currentLoopData = $properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <!-- listing-item -->
                                <div class="listing-item">
                                    <article class="geodir-category-listing fl-wrap">
                                        <div class="geodir-category-img">
                                            <?php if($property->display_image): ?>
                                                <a href="#"><img src="<?php echo e(Storage::url($property->display_image)); ?>" alt="<?php echo e($property->title); ?>"></a>
                                            <?php else: ?>
                                                <a href="#"><img src="images/no-image.jpg" alt="No Image"></a>
                                            <?php endif; ?>

                                            <?php if($property->user): ?>
                                                <div class="listing-avatar">
                                                    <a href="#"><img src="<?php echo e($property->user->avatar ?? 'images/avatar/default.jpg'); ?>" alt=""></a>
                                                    <span class="avatar-tooltip">Added By <strong><?php echo e($property->user->full_name ?? 'Admin'); ?></strong></span>
                                                </div>
                                            <?php endif; ?>

                                            <div class="sale-window"><?php echo e(strtoupper($property->type->name)); ?></div>

                                            <div class="geodir-category-opt">
                                                <div class="listing-rating card-popup-rainingvis" data-starrating2="<?php echo e($property->avg_rating ?? 4.5); ?>"></div>
                                                <div class="rate-class-name">
                                                    <div class="score">
                                                        <strong>
                                                            <?php if(($property->avg_rating ?? 0) >= 4.5): ?>
                                                                Very Good
                                                            <?php elseif(($property->avg_rating ?? 0) >= 3.5): ?>
                                                                Good
                                                            <?php elseif(($property->avg_rating ?? 0) >= 2.5): ?>
                                                                Average
                                                            <?php else: ?>
                                                                New
                                                            <?php endif; ?>
                                                        </strong> 
                                                        <?php echo e($property->reviews_count ?? 0); ?> Reviews
                                                    </div>
                                                    <span><?php echo e(number_format($property->avg_rating ?? 4.5, 1)); ?></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="geodir-category-content fl-wrap title-sin_item">
                                            <div class="geodir-category-content-title fl-wrap">
                                                <div class="geodir-category-content-title-item">
                                                    <h3 class="title-sin_map">
                                                            <a href="<?php echo e(route('app.property.show', \App\Helpers\HashId::encode($property->id))); ?>">
                                                                <?php echo e($property->title); ?>

                                                            </a>
                                                    </h3>
                                                    <div class="geodir-category-location fl-wrap">
                                                        <a href="#" class="map-item">
                                                            <i class="fas fa-map-marker-alt"></i> 
                                                            <?php echo e($property->village?->name ?? 'N/A'); ?>, 
                                                            <?php echo e($property->village?->district?->name ?? ''); ?>

                                                        </a>
                                                    </div>
                                                </div>
                                            </div>

                                            <p><?php echo e(Str::limit($property->description ?? 'No description available.', 100)); ?></p>

                                            <ul class="facilities-list fl-wrap">
                                                <?php $__currentLoopData = $property->amenities->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $amenity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <li><i class="fal fa-check"></i><span><?php echo e($amenity->name); ?></span></li>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                <?php if($property->amenities->count() == 0): ?>
                                                    <li><i class="fal fa-home"></i><span>Basic Amenities</span></li>
                                                    <li><i class="fal fa-shield"></i><span>Secure</span></li>
                                                <?php endif; ?>
                                            </ul>

                                            <div class="geodir-category-footer fl-wrap">
                                                <div class="geodir-opt-link">
                                                    <div class="geodir-category-price">
                                                        <?php echo e(number_format($property->rent_fee ?? 0)); ?> UGX 
                                                        <strong>/ <?php echo e($property->fee_duration_days ?? 30); ?> days</strong>
                                                    </div>
                                                </div>
                                                <div class="geodir-opt-list">
                                                    <a href="#" class="single-map-item" data-newlatitude="<?php echo e($property->latitude ?? '40.72956781'); ?>" 
                                                       data-newlongitude="<?php echo e($property->longitude ?? '-73.99726866'); ?>">
                                                        <i class="fal fa-map-marker-alt"></i>
                                                        <span class="geodir-opt-tooltip">On the map</span>
                                                    </a>
                                                    <a href="#" class="geodir-js-favorite">
                                                        <i class="fal fa-heart"></i>
                                                        <span class="geodir-opt-tooltip">Save</span>
                                                    </a>
                                                    <a href="#" class="geodir-js-booking">
                                                        <i class="fal fa-exchange"></i>
                                                        <span class="geodir-opt-tooltip">Find Directions</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                </div>
                                <!-- listing-item end -->
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="col-12 text-center py-5">
                                    <h4 class="text-muted">No properties found matching your criteria.</h4>
                                    <p>Try adjusting the filters or search term.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        <!-- listing-item-container end-->

                        <!-- pagination -->
                        <div class="pagination">
                            <?php if($properties->onFirstPage()): ?>
                                <a href="#" class="prevposts-link disabled"><i class="fa fa-caret-left"></i></a>
                            <?php else: ?>
                                <a href="<?php echo e($properties->previousPageUrl()); ?>" class="prevposts-link"><i class="fa fa-caret-left"></i></a>
                            <?php endif; ?>

                            <?php for($i = 1; $i <= $properties->lastPage(); $i++): ?>
                                <?php if($i == $properties->currentPage()): ?>
                                    <a href="#" class="current-page"><?php echo e($i); ?></a>
                                <?php else: ?>
                                    <a href="<?php echo e($properties->url($i)); ?>"><?php echo e($i); ?></a>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php if($properties->hasMorePages()): ?>
                                <a href="<?php echo e($properties->nextPageUrl()); ?>" class="nextposts-link"><i class="fa fa-caret-right"></i></a>
                            <?php else: ?>
                                <a href="#" class="nextposts-link disabled"><i class="fa fa-caret-right"></i></a>
                            <?php endif; ?>
                        </div>
                        <!-- pagination end-->

                    </div>
                    <!-- list-main-wrap end-->
                </div>
                <!--col-list-wrap end -->
            </div>
            <!--listing end-->
        </div>
        <!--row end-->
    </div>
    </form>
</section>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
    // District → Village cascading filter
   
        const districtSelect = document.getElementById('districtSelect');
        const villageSelect = document.getElementById('villageSelect');

        if (districtSelect && villageSelect) {
            function filterVillages() {
                const districtId = districtSelect.value;
                const options = villageSelect.options;

                // Reset display
                for (let i = 0; i < options.length; i++) {
                    options[i].style.display = '';
                }

                if (!districtId) return;

                // Hide villages not belonging to selected district
                for (let i = 0; i < options.length; i++) {
                    const option = options[i];
                    if (option.value !== '' && option.dataset.district !== districtId) {
                        option.style.display = 'none';
                    }
                }

                // Reset selected village if hidden
                if (villageSelect.value && villageSelect.options[villageSelect.selectedIndex].style.display === 'none') {
                    villageSelect.value = '';
                }
            }

            districtSelect.addEventListener('change', filterVillages);
            filterVillages(); // Run on page load
        }
    
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('app.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\homehub\resources\views/app/index.blade.php ENDPATH**/ ?>