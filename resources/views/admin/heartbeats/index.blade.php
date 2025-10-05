@extends('layouts.admin')

@section('page_title', 'Device Heartbeats')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-heartbeat"></i></div>
                            Device Heartbeats
                        </h1>
                        <div class="page-header-subtitle">
                            Listing all device heartbeats
                        </div>
                    </div>
                    <div class="col-12 col-xl-auto mt-4">
                        <a class="btn btn-light" href="{{ route('admin.heartbeats.create') }}"><i class="fas fa-fw fa-plus me-1"></i> Add Heartbeat</a>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <x-search-form
                    searchPlaceholder="Search heartbeats..."
                    :searchValue="request('search')"
                />
            </div>
        </div>
    </header>
    <div class="container-xl px-4 mt-n10">
        <div class="card">
            <div class="card-body p-3">
                <div class="table-responsive">
                     <table class="table table-hover mb-0 align-middle">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Device</th>
                                <th scope="col">Battery %</th>
                                <th scope="col">Network</th>
                                <th scope="col">Location</th>
                                <th scope="col">Created At</th>
                                <th scope="col" width="140">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($heartbeats as $heartbeat)
                                <tr>
                                    <td class="font-mono">{{ $heartbeat->id }}</td>
                                    <td>
                                        @if($heartbeat->device)
                                            <span class="badge bg-primary">{{ $heartbeat->device->make }} {{ $heartbeat->device->model }}</span>
                                            <br><small class="text-muted">{{ $heartbeat->device->imei }}</small>
                                        @else
                                            <span class="text-muted">Unknown Device</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($heartbeat->battery_percent !== null)
                                            <span class="badge {{ $heartbeat->battery_percent > 20 ? 'bg-success' : 'bg-warning' }}">
                                                {{ $heartbeat->battery_percent }}%
                                            </span>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($heartbeat->network_type)
                                            <span class="badge bg-info">{{ ucfirst($heartbeat->network_type) }}</span>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($heartbeat->gps_lat && $heartbeat->gps_lng)
                                            <small class="text-muted">{{ $heartbeat->gps_lat }}, {{ $heartbeat->gps_lng }}</small>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>@humanDateTime($heartbeat->created_at)</td>
                                    <td>
                                        <x-crud-actions :model="$heartbeat"/>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No heartbeats found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <x-pagination :models="$heartbeats" :appends="request()->query()"/>
                </div>
            </div>
        </div>
    </div>
@endsection
