@extends('layouts.base')
@section('page', 'Dashboard')

@section('content')

<div class="row g-4">

    <!-- Quick Stats Cards -->
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-circle bg-primary-subtle text-primary">
                        <i data-lucide="home" class="size-6"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">{{ number_format($stats['total_properties']) }}</h5>
                        <p class="text-muted mb-0 fs-sm">Total Properties</p>
                    </div>
                </div>
                <div class="mt-3 small">
                    <span class="text-success">
                        <i data-lucide="arrow-up-right" class="size-4"></i> {{ $recent['new_properties'] }} new this month
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-circle bg-success-subtle text-success">
                        <i data-lucide="users" class="size-6"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">{{ number_format($stats['active_users']) }}</h5>
                        <p class="text-muted mb-0 fs-sm">Active Users/Agents</p>
                    </div>
                </div>
                <div class="mt-3 small">
                    <span class="text-success">
                        <i data-lucide="arrow-up-right" class="size-4"></i> {{ $recent['new_users'] }} new
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-circle bg-info-subtle text-info">
                        <i data-lucide="building" class="size-6"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">{{ number_format($stats['total_types']) }}</h5>
                        <p class="text-muted mb-0 fs-sm">Property Types</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-circle bg-warning-subtle text-warning">
                        <i data-lucide="sparkles" class="size-6"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">{{ number_format($stats['total_amenities']) }}</h5>
                        <p class="text-muted mb-0 fs-sm">Amenities Defined</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="row g-4 mt-2">

    <!-- Properties Status Pie / Donut -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header">
                <h6 class="mb-0">Property Status</h6>
            </div>
            <div class="card-body text-center">
                <div id="propertyStatusChart" style="height: 220px;"></div>
                <div class="mt-4">
                    <div class="d-flex justify-content-center gap-4">
                        <div>
                            <span class="badge bg-success">Active</span>
                            <h6 class="mt-1 mb-0">{{ number_format($propertyStatus['active']) }}</h6>
                        </div>
                        <div>
                            <span class="badge bg-danger">Inactive</span>
                            <h6 class="mt-1 mb-0">{{ number_format($propertyStatus['inactive']) }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Property Types -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Most Common Property Types</h6>
                <small class="text-muted">by number of listings</small>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    @forelse($topTypes as $type)
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="size-8 rounded bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold">
                                    {{ $loop->iteration }}
                                </div>
                                <div>
                                    <h6 class="mb-0">{{ $type->name }}</h6>
                                    <small class="text-muted">{{ $type->properties_count }} properties</small>
                                </div>
                            </div>
                            <div class="progress flex-grow-1 mx-4" style="height: 8px;">
                                <div class="progress-bar bg-primary" role="progressbar"
                                     style="width: {{ $type->properties_count / $stats['total_properties'] * 100 }}%"
                                     aria-valuenow="{{ $type->properties_count / $stats['total_properties'] * 100 }}"
                                     aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <strong>{{ number_format($type->properties_count) }}</strong>
                        </div>
                    @empty
                        <div class="text-center py-5 text-muted">
                            No property types defined yet
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>

<div class="row g-4 mt-2">

    <!-- Rent Price Distribution -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header">
                <h6 class="mb-0">Rent Price Distribution</h6>
            </div>
            <div class="card-body">
                <div id="rentRangeChart" style="height: 280px;"></div>
            </div>
        </div>
    </div>

    <!-- Recent Activity Summary -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header">
                <h6 class="mb-0">Recent Activity (Last 30 Days)</h6>
            </div>
            <div class="card-body">
                <div class="row g-4 text-center">
                    <div class="col-6 col-md-4">
                        <div class="p-4 border rounded bg-light">
                            <h4 class="text-primary mb-1">{{ $recent['new_properties'] }}</h4>
                            <p class="mb-0 text-muted">New Properties</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="p-4 border rounded bg-light">
                            <h4 class="text-success mb-1">{{ $recent['new_users'] }}</h4>
                            <p class="mb-0 text-muted">New Users/Agents</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="p-4 border rounded bg-light">
                            <h4 class="text-info mb-1">{{ $recent['new_amenities'] }}</h4>
                            <p class="mb-0 text-muted">New Amenities</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>



<div class="row g-4 mt-4">

    <!-- Users & Property Ownership (Top Owners) -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header">
                <h6 class="mb-0">Top Property Owners</h6>
                <small class="text-muted">by number of properties owned</small>
            </div>
            <div class="card-body">
                @if($topOwners->isNotEmpty())
                    <div id="topOwnersChart" style="height: 400px;"></div>
                @else
                    <div class="text-center py-5 text-muted">
                        No properties assigned to owners yet
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- User Status (Active vs Inactive) -->
    <div class="col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header">
                <h6 class="mb-0">User Status</h6>
            </div>
            <div class="card-body text-center">
                <div id="userStatusChart" style="height: 400px;"></div>
                <div class="mt-3 d-flex justify-content-center gap-4">
                    <div>
                        <span class="badge bg-success">Active</span>
                        <h6 class="mt-1 mb-0">{{ number_format($userStatus['active']) }}</h6>
                    </div>
                    <div>
                        <span class="badge bg-danger">Inactive</span>
                        <h6 class="mt-1 mb-0">{{ number_format($userStatus['inactive']) }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Users by Role -->
    <div class="col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header">
                <h6 class="mb-0">Users by Role</h6>
            </div>
            <div class="card-body">
                @if($usersByRole->isNotEmpty())
                    <div id="usersByRoleChart" style="height: 400px;"></div>
                @else
                    <div class="text-center py-5 text-muted">
                        No roles assigned yet
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>


@endsection

@push('scripts')
<!-- ApexCharts CDN (add to your layout if not already present) -->
<script src="/assets/js/charts.js"></script>

<script>
// Property Status Donut Chart
var propertyStatusOptions = {
    chart: { type: 'donut', height: 220 },
    series: [{{ $propertyStatus['active'] }}, {{ $propertyStatus['inactive'] }}],
    labels: ['Active', 'Inactive'],
    colors: ['#0d6efd', '#dc3545'],
    legend: { show: false },
    plotOptions: {
        pie: {
            donut: {
                labels: {
                    show: true,
                    total: {
                        show: true,
                        label: 'Total',
                        formatter: function () { return '{{ number_format($stats['total_properties']) }}'; }
                    }
                }
            }
        }
    }
};
new ApexCharts(document.querySelector("#propertyStatusChart"), propertyStatusOptions).render();

// Rent Range Bar Chart
var rentRangeOptions = {
    chart: { type: 'bar', height: 280, toolbar: { show: false } },
    series: [{
        name: 'Properties',
        data: [
            {{ $rentRanges['No Rent'] ?? 0 }},
            {{ $rentRanges['< 1M'] ?? 0 }},
            {{ $rentRanges['1M - 3M'] ?? 0 }},
            {{ $rentRanges['3M - 7M'] ?? 0 }},
            {{ $rentRanges['> 7M'] ?? 0 }}
        ]
    }],
    plotOptions: { bar: { horizontal: false, columnWidth: '55%', endingShape: 'rounded' } },
    dataLabels: { enabled: false },
    stroke: { show: true, width: 2, colors: ['transparent'] },
    xaxis: { categories: ['No Rent', '< 1M', '1M-3M', '3M-7M', '> 7M'] },
    yaxis: { title: { text: 'Number of Properties' } },
    fill: { opacity: 1 },
    tooltip: { y: { formatter: function (val) { return val + " properties"; } } },
    colors: ['#0d6efd']
};
new ApexCharts(document.querySelector("#rentRangeChart"), rentRangeOptions).render();
</script>


<script>
// 1. Top Owners Bar Chart
var topOwnersOptions = {
    chart: { type: 'bar', height: 400, toolbar: { show: false } },
    series: [{
        name: 'Properties Owned',
        data: @json($topOwners->pluck('count')->toArray())
    }],
    plotOptions: { bar: { horizontal: true, barHeight: '70%', endingShape: 'rounded' } },
    dataLabels: { enabled: true, style: { colors: ['#000'] } },
    xaxis: {
        categories: @json($topOwners->pluck('name')->toArray()),
        title: { text: 'Number of Properties' }
    },
    colors: ['#0d6efd'],
    tooltip: { y: { formatter: val => val + " properties" } }
};
new ApexCharts(document.querySelector("#topOwnersChart"), topOwnersOptions).render();

// 2. User Status Donut Chart
var userStatusOptions = {
    chart: { type: 'donut', height: 400 },
    series: [{{ $userStatus['active'] }}, {{ $userStatus['inactive'] }}],
    labels: ['Active', 'Inactive'],
    colors: ['#198754', '#dc3545'],
    legend: { show: false },
    plotOptions: {
        pie: {
            donut: {
                labels: {
                    show: true,
                    total: {
                        show: true,
                        label: 'Total Users',
                        formatter: () => '{{ number_format($stats['total_users']) }}'
                    }
                }
            }
        }
    }
};
new ApexCharts(document.querySelector("#userStatusChart"), userStatusOptions).render();

// 3. Users by Role Bar Chart
var usersByRoleOptions = {
    chart: { type: 'bar', height: 400, toolbar: { show: false } },
    series: [{
        name: 'Users',
        data: @json($usersByRole->pluck('count')->toArray())
    }],
    plotOptions: { bar: { horizontal: false, columnWidth: '60%', endingShape: 'rounded' } },
    dataLabels: { enabled: false },
    xaxis: {
        categories: @json($usersByRole->pluck('name')->toArray()),
        labels: { rotate: -45, rotateAlways: false }
    },
    yaxis: { title: { text: 'Number of Users' } },
    colors: ['#6610f2'],
    tooltip: { y: { formatter: val => val + " users" } }
};
new ApexCharts(document.querySelector("#usersByRoleChart"), usersByRoleOptions).render();
</script>

@endpush