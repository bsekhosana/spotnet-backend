@extends('layouts.admin')

@section('page_title', 'Operator Details')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-user"></i></div>
                            {{ $operator->name }}
                        </h1>
                        <div class="page-header-subtitle">
                            Operator Details and Statistics
                        </div>
                    </div>
                    <div class="col-12 col-xl-auto mt-4">
                        <a class="btn btn-light me-2" href="{{ route('admin.operators.edit', $operator) }}"><i class="fas fa-fw fa-edit me-1"></i> Edit</a>
                        <a class="btn btn-primary" href="{{ route('admin.operators.index') }}"><i class="fas fa-fw fa-arrow-left me-1"></i> Back to Operators</a>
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
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Vouchers</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_vouchers'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-ticket-alt fa-2x text-gray-300"></i>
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
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Active Vouchers</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['active_vouchers'] }}</div>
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
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Revenue</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">${{ number_format($stats['total_revenue'], 2) }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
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
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Average Rating</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    @if($stats['average_rating'])
                                        {{ number_format($stats['average_rating'], 1) }}/5
                                    @else
                                        N/A
                                    @endif
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-star fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Operator Details -->
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">Operator Information</div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="fw-bold">Name:</td>
                                        <td>{{ $operator->name }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Phone:</td>
                                        <td>{{ $operator->phone }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Email:</td>
                                        <td>{{ $operator->email }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Circle:</td>
                                        <td>{{ $operator->circle->name ?? 'N/A' }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="fw-bold">Status:</td>
                                        <td>
                                            @switch($operator->status_key)
                                                @case('active')
                                                    <span class="badge bg-success">Active</span>
                                                    @break
                                                @case('inactive')
                                                    <span class="badge bg-secondary">Inactive</span>
                                                    @break
                                                @case('suspended')
                                                    <span class="badge bg-danger">Suspended</span>
                                                    @break
                                                @default
                                                    <span class="badge bg-secondary">{{ ucfirst($operator->status_key) }}</span>
                                            @endswitch
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Verification:</td>
                                        <td>
                                            @switch($operator->verified_key)
                                                @case('verified')
                                                    <span class="badge bg-success">Verified</span>
                                                    @break
                                                @case('pending')
                                                    <span class="badge bg-warning">Pending</span>
                                                    @break
                                                @case('rejected')
                                                    <span class="badge bg-danger">Rejected</span>
                                                    @break
                                                @default
                                                    <span class="badge bg-secondary">{{ ucfirst($operator->verified_key) }}</span>
                                            @endswitch
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Premium:</td>
                                        <td>
                                            @if($operator->premium)
                                                <span class="badge bg-warning">Premium</span>
                                            @else
                                                <span class="text-muted">Standard</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Public Reviews:</td>
                                        <td>
                                            @if($operator->show_reviews_public)
                                                <span class="badge bg-info">Enabled</span>
                                            @else
                                                <span class="text-muted">Disabled</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="fw-bold">Created:</td>
                                        <td>@humanDateTime($operator->created_at)</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Last Updated:</td>
                                        <td>@humanDateTime($operator->updated_at)</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header">Recent Vouchers</div>
                    <div class="card-body">
                        @forelse($operator->vouchers->take(5) as $voucher)
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div>
                                    <div class="fw-bold">#{{ $voucher->code }}</div>
                                    <div class="small text-muted">{{ $voucher->plan->name ?? 'N/A' }}</div>
                                    <div class="small text-muted">{{ $voucher->created_at->diffForHumans() }}</div>
                                </div>
                                <div>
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
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-ticket-alt fa-2x mb-2"></i>
                                <div>No vouchers yet</div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
