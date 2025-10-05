@extends('layouts.admin')

@section('page_title', 'Sessions')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-wifi"></i></div>
                            Sessions
                        </h1>
                        <div class="page-header-subtitle">
                            Manage active and completed sessions
                        </div>
                    </div>
                    <div class="col-12 col-xl-auto mt-4">
                        <a class="btn btn-light" href="{{ route('admin.sessions.create') }}"><i class="fas fa-fw fa-plus me-1"></i> Add Session</a>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <form method="get">
                    <div class="row g-2">
                        <div class="col-md-3 col-xl-4">
                            <div class="input-group input-group-joined">
                                <span class="input-group-text">
                                    <i class="fas fa-fw fa-magnifying-glass"></i>
                                </span>
                                <input type="text" class="form-control ps-0" id="search" name="search" placeholder="Search sessions..." value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-3 col-xl-2">
                            <select id="status" name="status" class="form-control">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>
                        <div class="col-md-3 col-xl-2">
                            <select id="device_id" name="device_id" class="form-control">
                                <option value="">All Devices</option>
                                @foreach($devices as $device)
                                    <option value="{{ $device->id }}" {{ request('device_id') == $device->id ? 'selected' : '' }}>
                                        {{ $device->make }} {{ $device->model }} ({{ $device->imei }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-xl-2 text-center">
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
                                <th scope="col">Client</th>
                                <th scope="col">Voucher</th>
                                <th scope="col">Operator</th>
                                <th scope="col">Device</th>
                                <th scope="col">Status</th>
                                <th scope="col">Duration</th>
                                <th scope="col">Started At</th>
                                <th scope="col" width="140">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sessions as $session)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-3 bg-primary text-white d-flex align-items-center justify-content-center">
                                                <i class="fas fa-user"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ $session->client_name ?? 'Unknown' }}</div>
                                                <div class="small text-muted">MAC: {{ $session->client_mac_suffix }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($session->voucher)
                                            <a href="{{ route('admin.vouchers.show', $session->voucher) }}" class="fw-bold">#{{ $session->voucher->code }}</a>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($session->voucher && $session->voucher->operator)
                                            <a href="{{ route('admin.operators.show', $session->voucher->operator) }}" class="fw-bold">{{ $session->voucher->operator->name }}</a>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($session->device)
                                            <div class="small">{{ $session->device->make }} {{ $session->device->model }}</div>
                                            <div class="small text-muted font-mono">{{ $session->device->imei }}</div>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($session->ended_at)
                                            <span class="badge bg-success">Completed</span>
                                        @else
                                            <span class="badge bg-primary">Active</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($session->ended_at)
                                            {{ $session->started_at->diffInMinutes($session->ended_at) }} min
                                        @else
                                            {{ $session->started_at->diffInMinutes(now()) }} min
                                        @endif
                                    </td>
                                    <td>@humanDateTime($session->started_at)</td>
                                    <td>
                                        <x-crud-actions :model="$session"/>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">No sessions found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <x-pagination :models="$sessions" :appends="$appends ?? null"/>
                </div>
            </div>
        </div>
    </div>
@endsection
