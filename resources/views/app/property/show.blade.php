@extends('app.base')

@section('page', $property->title)

@section('content')

<!-- Hero Section -->
<section class="list-single-hero" data-scrollax-parent="true" id="sec1">
    <div class="bg par-elem" 
         data-bg="{{ $property->display_image ? Storage::url($property->display_image) : 'images/bg/9.jpg' }}" 
         data-scrollax="properties: { translateY: '30%' }"></div>

    <div class="list-single-hero-title fl-wrap">
        <div class="container">
            <div class="row">
                <div class="col-md-7">
                    <div class="listing-rating-wrap">
                        <div class="listing-rating card-popup-rainingvis" data-starrating2="4.5"></div>
                    </div>
                    <h2><span>{{ $property->title }}</span></h2>
                    <div class="list-single-header-contacts fl-wrap">
                        <ul>
                            @if($property->owner)
                                <li><i class="far fa-user"></i> <a href="#">{{ $property->owner->fullName() }}</a></li>
                            @endif
                            @if($property->village)
                                <li><i class="far fa-map-marker-alt"></i> 
                                    <a href="#">{{ $property->village->name }}, {{ $property->village->district?->name ?? '' }}</a>
                                </li>
                            @endif
                            <li><i class="far fa-calendar-alt"></i> Added {{ $property->created_at->diffForHumans() }}</li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="list-single-hero-details fl-wrap">
                        <div class="list-single-hero-rating">
                            <div class="rate-class-name">
                                <div class="score"><strong>Very Good</strong> ({{ $property->gallery->count() }} photos)</div>
                                <span>4.5</span>
                            </div>
                            <!-- Placeholder ratings - customize later -->
                            <div class="list-single-hero-rating-list">
                                <div class="rate-item fl-wrap">
                                    <div class="rate-item-title fl-wrap"><span>Quality</span></div>
                                    <div class="rate-item-bg" data-percent="90%"><div class="rate-item-line color-bg"></div></div>
                                    <div class="rate-item-percent">4.5</div>
                                </div>
                                <!-- ... more rating items ... -->
                            </div>
                        </div>

                        <div class="list-single-hero-links">
                            <a class="lisd-link" href="#contactOwner"><i class="fal fa-bookmark"></i> Contact Owner</a>
                            <a class="lisd-link" href="#sec5"><i class="fal fa-comment-alt-check"></i> Add Review</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="breadcrumbs-hero-buttom fl-wrap">
                <div class="breadcrumbs">
                    <a href="{{ route('app.index') }}">Home</a>
                    <a href="{{ route('app.index') }}">Properties</a>
                    <span>{{ $property->title }}</span>
                </div>
                <div class="list-single-hero-price">
                    {{ number_format($property->rent_fee ?? 0) }} UGX 
                    <strong>/ {{ $property->fee_duration_days }} days</strong>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="grey-blue-bg small-padding scroll-nav-container" id="sec2">
    <!-- Scroll Navigation -->
    <div class="scroll-nav-wrapper fl-wrap">
        <div class="container">
            <nav class="scroll-nav scroll-init">
                <ul>
                    <li><a class="act-scrlink" href="#sec1">Top</a></li>
                    <li><a href="#sec2">Details</a></li>
                    <li><a href="#sec3">Amenities</a></li>
                    <li><a href="#sec4">Gallery</a></li>
                    <li><a href="#sec5">Reviews</a></li>
                </ul>
            </nav>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <!-- Left Column: Main Details -->
            <div class="col-md-8">
                <div class="list-single-main-container">

                    <!-- Gallery -->
                    <div class="list-single-main-media fl-wrap">
                        <div class="gallery-items grid-small-pad list-single-gallery three-coulms lightgallery">
                            @if($property->display_image)
                                <div class="gallery-item">
                                    <img src="{{ Storage::url($property->display_image) }}" alt="{{ $property->title }}">
                                    <a href="{{ Storage::url($property->display_image) }}" class="gal-link popup-image">
                                        <i class="fa fa-search"></i>
                                    </a>
                                </div>
                            @endif

                            @foreach($property->gallery as $media)
                                <div class="gallery-item">
                                    @if($media->isImage())
                                        <img src="{{ Storage::url($media->file_path) }}" alt="{{ $media->file_name }}">
                                        <a href="{{ Storage::url($media->file_path) }}" class="gal-link popup-image">
                                            <i class="fa fa-search"></i>
                                        </a>
                                    @else
                                        <video controls>
                                            <source src="{{ Storage::url($media->file_path) }}" type="{{ $media->file_type }}">
                                        </video>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- About -->
                    <div class="list-single-main-item fl-wrap" id="sec2">
                        <div class="list-single-main-item-title fl-wrap">
                            <h3>About this Property</h3>
                        </div>
                        <p>{{ $property->description ?? 'No detailed description available.' }}</p>
                    </div>

                    <!-- Amenities -->
                    <div class="list-single-main-item fl-wrap" id="sec3">
                        <div class="list-single-main-item-title fl-wrap">
                            <h3>Amenities</h3>
                        </div>
                        <div class="listing-features fl-wrap">
                            <ul>
                                @forelse($property->amenities as $amenity)
                                    <li><i class="fal fa-check"></i><span>{{ $amenity->name }}</span></li>
                                @empty
                                    <li>No amenities listed</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>

                    <!-- More sections (units, location details, etc.) can be added here -->
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-md-4">
                <div class="box-widget-wrap">
                    <!-- Contact / Price -->
                    <div class="box-widget-item fl-wrap">
                        <div class="box-widget">
                            <div class="box-widget-content">
                                <div class="box-widget-item-header">
                                    <h3>Pricing & Contact</h3>
                                </div>
                                <div class="box-widget-list">
                                    <ul>
                                        <li><span><i class="fal fa-money-bill-wave"></i> Rent:</span> 
                                            {{ number_format($property->rent_fee ?? 0) }} UGX / {{ $property->fee_duration_days }} days
                                        </li>
                                        <li><span><i class="fal fa-home"></i> Units:</span> {{ $property->units }}</li>
                                        @if($property->owner)
                                            <li><span><i class="fal fa-user"></i> Owner:</span> 
                                                <a href="#">{{ $property->owner->fullName() }}</a>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                                <a href="#contactOwner" class="btn color-bg w-100 mt-3">Contact Owner</a>
                            </div>
                        </div>
                    </div>

                    <!-- Related Properties -->
                    @if($related->isNotEmpty())
                        <div class="box-widget-item fl-wrap">
                            <div class="box-widget widget-posts">
                                <div class="box-widget-content">
                                    <div class="box-widget-item-header">
                                        <h3>Similar Properties</h3>
                                    </div>
                                    <div class="widget-posts fl-wrap">
                                        <ul>
                                            @foreach($related as $rel)
                                                <li class="clearfix">
                                                    <a href="{{ route('app.property.show', \App\Helpers\HashId::encode($rel->id)) }}" 
                                                       class="widget-posts-img">
                                                        <img src="{{ Storage::url($rel->display_image ?? 'images/no-image.jpg') }}" alt="">
                                                    </a>
                                                    <div class="widget-posts-descr">
                                                        <a href="{{ route('app.property.show', \App\Helpers\HashId::encode($rel->id)) }}">
                                                            {{ $rel->title }}
                                                        </a>
                                                        <div class="geodir-category-location fl-wrap">
                                                            <i class="fas fa-map-marker-alt"></i> 
                                                            {{ $rel->village?->name ?? 'N/A' }}
                                                        </div>
                                                        <span class="rooms-price">
                                                            {{ number_format($rel->rent_fee ?? 0) }} UGX
                                                        </span>
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@endsection