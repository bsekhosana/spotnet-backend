@extends('layouts.admin')

@section('page_title', 'Revenue Profiles')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-chart-line"></i></div>
                            Revenue Profiles
                        </h1>
                        <div class="page-header-subtitle">
                            Listing all revenue profiles
                        </div>
                    </div>
                    <div class="col-12 col-xl-auto mt-4">
                        <a class="btn btn-light" href="{{ route('admin.revenue-profiles.create') }}"><i class="fas fa-fw fa-plus me-1"></i> Add Revenue Profile</a>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <x-search-form
                    searchPlaceholder="Search revenue profiles..."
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
                                <th scope="col">Circle</th>
                                <th scope="col">Model</th>
                                <th scope="col">Split %</th>
                                <th scope="col">Daily Fee</th>
                                <th scope="col">Active</th>
                                <th scope="col">Created At</th>
                                <th scope="col" width="140">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($profiles as $profile)
                                <tr>
                                    <td class="font-mono">{{ $profile->id }}</td>
                                    <td>{{ $profile->circle->name ?? 'N/A' }}</td>
                                    <td><span class="badge bg-info">{{ ucfirst($profile->model_key) }}</span></td>
                                    <td>
                                        @if($profile->split_percent)
                                            {{ $profile->split_percent }}%
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($profile->daily_fee_cents)
                                            ${{ number_format($profile->daily_fee_cents / 100, 2) }}
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($profile->active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>@humanDateTime($profile->created_at)</td>
                                    <td>
                                        <x-crud-actions :model="$profile"/>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">No revenue profiles found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <x-pagination :models="$profiles" :appends="request()->query()"/>
                </div>
            </div>
        </div>
    </div>
@endsection
