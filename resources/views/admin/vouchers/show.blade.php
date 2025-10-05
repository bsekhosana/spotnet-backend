@extends('layouts.admin')

@section('page_title', 'Voucher Details')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-ticket-alt"></i></div>
                            Voucher #{{ $voucher->code }}
                        </h1>
                        <div class="page-header-subtitle">
                            Voucher Details and Usage Statistics
                        </div>
                    </div>
                    <div class="col-12 col-xl-auto mt-4">
                        <a class="btn btn-light me-2" href="{{ route('admin.vouchers.edit', $voucher) }}"><i class="fas fa-fw fa-edit me-1"></i> Edit</a>
                        <a class="btn btn-primary" href="{{ route('admin.vouchers.index') }}"><i class="fas fa-fw fa-arrow-left me-1"></i> Back to Vouchers</a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xl px-4 mt-n10">
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Sessions</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_sessions'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-wifi fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Active Sessions</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['active_sessions'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Usage</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['total_usage_time']) }} min</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clock fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Days Since Issued</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    @if($stats['days_since_issued'])
                                        {{ $stats['days_since_issued'] }}
                                    @else
                                        N/A
                                    @endif
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-calendar fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Voucher Details -->
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">Voucher Information</div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="fw-bold">Code:</td>
                                        <td><span class="font-mono">{{ $voucher->code }}</span></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Plan:</td>
                                        <td>{{ $voucher->plan->name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Circle:</td>
                                        <td>{{ $voucher->circle->name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Operator:</td>
                                        <td>
                                            @if($voucher->operator)
                                                <a href="{{ route('admin.operators.show', $voucher->operator) }}">{{ $voucher->operator->name }}</a>
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="fw-bold">Status:</td>
                                        <td>
                                            @switch($voucher->status_key)
                                                @case('active')
                                                    <span class="badge bg-success">Active</span>
                                                    @break
                                                @case('used')
                                                    <span class="badge bg-info">Used</span>
                                                    @break
                                                @case('expired')
                                                    <span class="badge bg-warning">Expired</span>
                                                    @break
                                                @default
                                                    <span class="badge bg-secondary">{{ ucfirst($voucher->status_key) }}</span>
                                            @endswitch
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Issued At:</td>
                                        <td>@humanDateTime($voucher->issued_at)</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Activated At:</td>
                                        <td>@humanDateTime($voucher->activated_at)</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Expires At:</td>
                                        <td>@humanDateTime($voucher->expires_at)</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Sessions -->
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header">Recent Sessions</div>
                    <div class="card-body">
                        @forelse($voucher->sessions->take(5) as $session)
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div>
                                    <div class="fw-bold">{{ $session->client_name ?? 'Unknown Client' }}</div>
                                    <div class="small text-muted">MAC: {{ $session->client_mac_suffix ?? 'N/A' }}</div>
                                    <div class="small text-muted">{{ $session->created_at->diffForHumans() }}</div>
                                </div>
                                <div>
                                    @if($session->ended_at)
                                        <span class="badge bg-success">Completed</span>
                                    @else
                                        <span class="badge bg-primary">Active</span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-wifi fa-2x mb-2"></i>
                                <div>No sessions yet</div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
