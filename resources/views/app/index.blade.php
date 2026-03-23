@extends('app.base')

@section('page', 'Properties')

@section('content')

<section class="grey-blue-bg small-padding" id="sec1">
    <form method="GET" action="{{ route('app.index') }}" class="main-search-form">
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
                                            @foreach($types as $type)
                                                <option value="{{ $type->id }}" {{ request('type') == $type->id ? 'selected' : '' }}>
                                                    {{ $type->name }}
                                                </option>
                                            @endforeach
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
                                        @foreach($districts as $district)
                                            <option value="{{ $district->id }}" {{ request('district') == $district->id ? 'selected' : '' }}>
                                                {{ $district->name }}
                                            </option>
                                        @endforeach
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
                                        @foreach($villages as $village)
                                            <option value="{{ $village->id }}" 
                                                    data-district="{{ $village->district_id }}"
                                                    {{ request('village') == $village->id ? 'selected' : '' }}>
                                                {{ $village->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Village -->
                            <div class="col-md-3">
                                <div class="col-list-search-input-item  date-container fl-wrap">
                                    <label>Key words</label>
                                    <span class="header-search-input-item-icon"><i class="fal fa-location-dot"></i></span>
                                     <input type="text" name="search" class="form-control" 
                                                       placeholder="Search properties..." value="{{ request('search') }}">
                                </div>
                            </div>


                        </div>

                        <div class="row " style="margin-top: 10px;">
                            <div class="col-md-3">
                                <div class="col-list-search-input-item  date-container fl-wrap">
                                    <label>Rooms</label>
                                    <span class="header-search-input-item-icon"><i class="fal fa-location-dot"></i></span>
                                     <input type="text" name="rooms" class="form-control" 
                                                       placeholder="Rooms " value="{{ request('rooms') }}">
                                </div>
                            </div>


                             <div class="col-md-3">
                                <div class="col-list-search-input-item  date-container fl-wrap">
                                    <label>Units</label>
                                    <span class="header-search-input-item-icon"><i class="fal fa-location-dot"></i></span>
                                     <input type="text" name="units" class="form-control" 
                                                       placeholder="Units " value="{{ request('units') }}">
                                </div>
                            </div>


                            <div class="col-md-3">
                                <div class="col-list-search-input-item  date-container fl-wrap">
                                    <label>Min Price</label>
                                    <span class="header-search-input-item-icon"><i class="fal fa-location-dot"></i></span>
                                     <input type="text" name="min_price" class="form-control" 
                                                       placeholder="Ugx.. "  id="minPrice" value="{{ request('min_price') }}">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="col-list-search-input-item  date-container fl-wrap">
                                    <label>Max Price</label>
                                    <span class="header-search-input-item-icon"><i class="fal fa-location-dot"></i></span>
                                     <input type="text" name="max_price" class="form-control" 
                                                       placeholder="Ugx.. "  id="maxPrice"  value="{{ request('max_price') }}">
                                </div>
                            </div>
                               
                                <div class="search-input-item small-input "  style="width: 100%">
                                        <div class="col-list-search-input-item fl-wrap" >
                                            <button class="header-search-button"  onclick="window.location.href='{{ route('properties.index') }}?filter=1'">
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
                                                        @foreach($amenities->take(8) as $amenity)
                                                            <li>
                                                                <input id="amenity-{{ $amenity->id }}" type="checkbox" 
                                                                       name="amenities[]" value="{{ $amenity->id }}"
                                                                       {{ in_array($amenity->id, request('amenities', [])) ? 'checked' : '' }}>
                                                                <label for="amenity-{{ $amenity->id }}">{{ $amenity->name }}</label>
                                                            </li>
                                                        @endforeach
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
                                <h2>Results For : <span>{{ $properties->total() }} Properties</span></h2>
                                @if(request('type') && $types->find(request('type')))
                                    <small>in {{ $types->find(request('type'))->name }}</small>
                                @endif
                            </div>

                            <!-- price-opt -->
                            <div class="price-opt">
                                <span class="price-opt-title">Sort results by:</span>
                                <div class="listsearch-input-item">
                                    <select name="sort" class="chosen-select no-search-select">
                                        <option value="">Popularity</option>
                                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: low to high</option>
                                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: high to low</option>
                                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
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
                            @forelse($properties as $property)
                                <!-- listing-item -->
                                <div class="listing-item">
                                    <article class="geodir-category-listing fl-wrap">
                                        <div class="geodir-category-img">
                                            @if($property->display_image)
                                                <a href="#"><img src="{{ Storage::url($property->display_image) }}" alt="{{ $property->title }}"></a>
                                            @else
                                                <a href="#"><img src="images/no-image.jpg" alt="No Image"></a>
                                            @endif

                                            @if($property->user)
                                                <div class="listing-avatar">
                                                    <a href="#"><img src="{{ $property->user->avatar ?? 'images/avatar/default.jpg' }}" alt=""></a>
                                                    <span class="avatar-tooltip">Added By <strong>{{ $property->user->full_name ?? 'Admin' }}</strong></span>
                                                </div>
                                            @endif

                                            <div class="sale-window">{{ strtoupper($property->type->name)}}</div>

                                            <div class="geodir-category-opt">
                                                <div class="listing-rating card-popup-rainingvis" data-starrating2="{{ $property->avg_rating ?? 4.5 }}"></div>
                                                <div class="rate-class-name">
                                                    <div class="score">
                                                        <strong>
                                                            @if(($property->avg_rating ?? 0) >= 4.5)
                                                                Very Good
                                                            @elseif(($property->avg_rating ?? 0) >= 3.5)
                                                                Good
                                                            @elseif(($property->avg_rating ?? 0) >= 2.5)
                                                                Average
                                                            @else
                                                                New
                                                            @endif
                                                        </strong> 
                                                        {{ $property->reviews_count ?? 0 }} Reviews
                                                    </div>
                                                    <span>{{ number_format($property->avg_rating ?? 4.5, 1) }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="geodir-category-content fl-wrap title-sin_item">
                                            <div class="geodir-category-content-title fl-wrap">
                                                <div class="geodir-category-content-title-item">
                                                    <h3 class="title-sin_map">
                                                            <a href="{{ route('app.property.show', \App\Helpers\HashId::encode($property->id)) }}">
                                                                {{ $property->title }}
                                                            </a>
                                                    </h3>
                                                    <div class="geodir-category-location fl-wrap">
                                                        <a href="#" class="map-item">
                                                            <i class="fas fa-map-marker-alt"></i> 
                                                            {{ $property->village?->name ?? 'N/A' }}, 
                                                            {{ $property->village?->district?->name ?? '' }}
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>

                                            <p>{{ Str::limit($property->description ?? 'No description available.', 100) }}</p>

                                            <ul class="facilities-list fl-wrap">
                                                @foreach($property->amenities->take(4) as $amenity)
                                                    <li><i class="fal fa-check"></i><span>{{ $amenity->name }}</span></li>
                                                @endforeach
                                                @if($property->amenities->count() == 0)
                                                    <li><i class="fal fa-home"></i><span>Basic Amenities</span></li>
                                                    <li><i class="fal fa-shield"></i><span>Secure</span></li>
                                                @endif
                                            </ul>

                                            <div class="geodir-category-footer fl-wrap">
                                                <div class="geodir-opt-link">
                                                    <div class="geodir-category-price">
                                                        {{ number_format($property->rent_fee ?? 0) }} UGX 
                                                        <strong>/ {{ $property->fee_duration_days ?? 30 }} days</strong>
                                                    </div>
                                                </div>
                                                <div class="geodir-opt-list">
                                                    <a href="#" class="single-map-item" data-newlatitude="{{ $property->latitude ?? '40.72956781' }}" 
                                                       data-newlongitude="{{ $property->longitude ?? '-73.99726866' }}">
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
                            @empty
                                <div class="col-12 text-center py-5">
                                    <h4 class="text-muted">No properties found matching your criteria.</h4>
                                    <p>Try adjusting the filters or search term.</p>
                                </div>
                            @endforelse
                        </div>
                        <!-- listing-item-container end-->

                        <!-- pagination -->
                        <div class="pagination">
                            @if($properties->onFirstPage())
                                <a href="#" class="prevposts-link disabled"><i class="fa fa-caret-left"></i></a>
                            @else
                                <a href="{{ $properties->previousPageUrl() }}" class="prevposts-link"><i class="fa fa-caret-left"></i></a>
                            @endif

                            @for($i = 1; $i <= $properties->lastPage(); $i++)
                                @if($i == $properties->currentPage())
                                    <a href="#" class="current-page">{{ $i }}</a>
                                @else
                                    <a href="{{ $properties->url($i) }}">{{ $i }}</a>
                                @endif
                            @endfor

                            @if($properties->hasMorePages())
                                <a href="{{ $properties->nextPageUrl() }}" class="nextposts-link"><i class="fa fa-caret-right"></i></a>
                            @else
                                <a href="#" class="nextposts-link disabled"><i class="fa fa-caret-right"></i></a>
                            @endif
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
@endsection
@push('scripts')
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
@endpush