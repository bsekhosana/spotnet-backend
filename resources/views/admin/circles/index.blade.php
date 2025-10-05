@extends('layouts.admin')

@section('page_title', 'Circles')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-sitemap"></i></div>
                            Circles
                        </h1>
                        <div class="page-header-subtitle">
                            Manage circles and their configurations
                        </div>
                    </div>
                    <div class="col-12 col-xl-auto mt-4">
                        <a class="btn btn-light" href="{{ route('admin.circles.create') }}"><i class="fas fa-fw fa-plus me-1"></i> Add Circle</a>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <x-search-form
                    :search-placeholder="'Search circles...'"
                    :search-value="request('search')"
                    :filters="[
                        [
                            'name' => 'status',
                            'type' => 'select',
                            'placeholder' => 'All Status',
                            'options' => ['active' => 'Active', 'inactive' => 'Inactive']
                        ]
                    ]"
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
                                <th scope="col">Name</th>
                                <th scope="col">Description</th>
                                <th scope="col">Status</th>
                                <th scope="col">Premium Allowed</th>
                                <th scope="col">Operators</th>
                                <th scope="col">Devices</th>
                                <th scope="col">Created At</th>
                                <th scope="col" width="140">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($circles as $circle)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-3 bg-primary text-white d-flex align-items-center justify-content-center">
                                                <i class="fas fa-sitemap"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ $circle->name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($circle->description)
                                            <div class="text-truncate" style="max-width: 200px;" title="{{ $circle->description }}">
                                                {{ Str::limit($circle->description, 50) }}
                                            </div>
                                        @else
                                            <span class="text-muted">No description</span>
                                        @endif
                                    </td>
                                    <td>
                                        @switch($circle->status_key)
                                            @case('active')
                                                <span class="badge bg-success">Active</span>
                                                @break
                                            @case('inactive')
                                                <span class="badge bg-secondary">Inactive</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">{{ ucfirst($circle->status_key) }}</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        @if($circle->premium_allowed)
                                            <span class="badge bg-warning">Yes</span>
                                        @else
                                            <span class="text-muted">No</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $circle->operators_count }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $circle->devices_count }}</span>
                                    </td>
                                    <td>@humanDateTime($circle->created_at)</td>
                                    <td>
                                        <x-crud-actions :model="$circle"/>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">No circles found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <x-pagination :models="$circles" :appends="$appends ?? null"/>
                </div>
            </div>
        </div>
    </div>
@endsection
