@extends('layouts.admin')

@section('page_title', 'Devices')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-mobile-alt"></i></div>
                            Devices
                        </h1>
                        <div class="page-header-subtitle">
                            Manage registered devices and their status
                        </div>
                    </div>
                    <div class="col-12 col-xl-auto mt-4">
                        <a class="btn btn-light" href="{{ route('admin.devices.create') }}"><i class="fas fa-fw fa-plus me-1"></i> Add Device</a>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <form method="get">
                    <div class="row g-2">
                        <div class="col-md-4 col-xl-5">
                            <div class="input-group input-group-joined">
                                <span class="input-group-text">
                                    <i class="fas fa-fw fa-magnifying-glass"></i>
                                </span>
                                <input type="text" class="form-control ps-0" id="search" name="search" placeholder="Search devices..." value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-4 col-xl-3">
                            <select id="status" name="status" class="form-control">
                                <option value="">All Status</option>
                                @foreach(['active' => 'Active', 'inactive' => 'Inactive', 'maintenance' => 'Maintenance'] as $value => $title)
                                    <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>{{ $title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 col-xl-2">
                            <select id="circle_id" name="circle_id" class="form-control">
                                <option value="">All Circles</option>
                                @foreach($circles as $circle)
                                    <option value="{{ $circle->id }}" {{ request('circle_id') == $circle->id ? 'selected' : '' }}>{{ $circle->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 col-xl-2 text-center">
                            <button type="submit" class="btn btn-primary-soft me-1 w-48" title="Search">
                                <i class="fas fa-fw fa-search"></i>
                            </button>
                            <a href="{{ url()->current() }}" class="btn btn-primary-soft w-48" title="Clear">
                                <i class="fas fa-fw fa-delete-left"></i>
                            </a>
                        </div>
                    </div>
                </form>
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
                                <th scope="col">Device</th>
                                <th scope="col">IMEI</th>
                                <th scope="col">Circle</th>
                                <th scope="col">Status</th>
                                <th scope="col">Last Heartbeat</th>
                                <th scope="col">Max Concurrent</th>
                                <th scope="col">Created At</th>
                                <th scope="col" width="140">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($devices as $device)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-3 bg-primary text-white d-flex align-items-center justify-content-center">
                                                <i class="fas fa-mobile-alt"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ $device->make }} {{ $device->model }}</div>
                                                <div class="small text-muted">Android {{ $device->android_version }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="font-mono">{{ $device->imei }}</td>
                                    <td>{{ $device->circle->name ?? 'N/A' }}</td>
                                    <td>
                                        @switch($device->status_key)
                                            @case('active')
                                                <span class="badge bg-success">Active</span>
                                                @break
                                            @case('inactive')
                                                <span class="badge bg-secondary">Inactive</span>
                                                @break
                                            @case('maintenance')
                                                <span class="badge bg-warning">Maintenance</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">{{ ucfirst($device->status_key) }}</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        @if($device->last_heartbeat_at)
                                            <span class="text-success">{{ $device->last_heartbeat_at->diffForHumans() }}</span>
                                        @else
                                            <span class="text-danger">Never</span>
                                        @endif
                                    </td>
                                    <td>{{ $device->max_concurrent }}</td>
                                    <td>@humanDateTime($device->created_at)</td>
                                    <td>
                                        <x-crud-actions :model="$device"/>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">No devices found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <x-pagination :models="$devices" :appends="$appends ?? null"/>
                </div>
            </div>
        </div>
    </div>
@endsection
