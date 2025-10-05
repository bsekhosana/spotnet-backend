@extends('layouts.admin')

@section('page_title', 'Vouchers')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-ticket-alt"></i></div>
                            Vouchers
                        </h1>
                        <div class="page-header-subtitle">
                            Manage vouchers and their usage
                        </div>
                    </div>
                    <div class="col-12 col-xl-auto mt-4">
                        <a class="btn btn-light" href="{{ route('admin.vouchers.create') }}"><i class="fas fa-fw fa-plus me-1"></i> Add Voucher</a>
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
                                <input type="text" class="form-control ps-0" id="search" name="search" placeholder="Search vouchers..." value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-3 col-xl-2">
                            <select id="status" name="status" class="form-control">
                                <option value="">All Status</option>
                                @foreach(['active' => 'Active', 'used' => 'Used', 'expired' => 'Expired'] as $value => $title)
                                    <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>{{ $title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-xl-2">
                            <select id="circle_id" name="circle_id" class="form-control">
                                <option value="">All Circles</option>
                                @foreach($circles as $circle)
                                    <option value="{{ $circle->id }}" {{ request('circle_id') == $circle->id ? 'selected' : '' }}>{{ $circle->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-xl-2">
                            <select id="operator_id" name="operator_id" class="form-control">
                                <option value="">All Operators</option>
                                @foreach($operators as $operator)
                                    <option value="{{ $operator->id }}" {{ request('operator_id') == $operator->id ? 'selected' : '' }}>{{ $operator->name }}</option>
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
                                <th scope="col">Code</th>
                                <th scope="col">Plan</th>
                                <th scope="col">Operator</th>
                                <th scope="col">Circle</th>
                                <th scope="col">Status</th>
                                <th scope="col">Issued At</th>
                                <th scope="col">Expires At</th>
                                <th scope="col" width="140">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vouchers as $voucher)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-3 bg-primary text-white d-flex align-items-center justify-content-center">
                                                <i class="fas fa-ticket-alt"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold font-mono">{{ $voucher->code }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $voucher->plan->name ?? 'N/A' }}</td>
                                    <td>
                                        @if($voucher->operator)
                                            <a href="{{ route('admin.operators.show', $voucher->operator) }}" class="fw-bold">{{ $voucher->operator->name }}</a>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>{{ $voucher->circle->name ?? 'N/A' }}</td>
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
                                    <td>@humanDateTime($voucher->issued_at)</td>
                                    <td>@humanDateTime($voucher->expires_at)</td>
                                    <td>
                                        <x-crud-actions :model="$voucher"/>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">No vouchers found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <x-pagination :models="$vouchers" :appends="$appends ?? null"/>
                </div>
            </div>
        </div>
    </div>
@endsection
