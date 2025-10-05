@extends('layouts.admin')

@section('page_title', 'Operator Plan Overrides')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-exchange-alt"></i></div>
                            Operator Plan Overrides
                        </h1>
                        <div class="page-header-subtitle">
                            Listing all operator plan overrides
                        </div>
                    </div>
                    <div class="col-12 col-xl-auto mt-4">
                        <a class="btn btn-light" href="{{ route('admin.operator-plan-overrides.create') }}"><i class="fas fa-fw fa-plus me-1"></i> Add Override</a>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <x-search-form
                    searchPlaceholder="Search operator plan overrides..."
                    :searchValue="request('search')"
                    :filters="[
                        [
                            'name' => 'active',
                            'type' => 'select',
                            'placeholder' => 'Status',
                            'options' => [
                                'yes' => 'Active',
                                'no' => 'Inactive'
                            ]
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
                                <th scope="col">ID</th>
                                <th scope="col">Operator</th>
                                <th scope="col">Plan</th>
                                <th scope="col">Price Override</th>
                                <th scope="col">Active</th>
                                <th scope="col">Created At</th>
                                <th scope="col" width="140">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($overrides as $override)
                                <tr>
                                    <td class="font-mono">{{ $override->id }}</td>
                                    <td>
                                        <span class="badge bg-primary">{{ $override->operator->name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $override->plan->name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        @if($override->price_override_cents)
                                            <span class="text-success fw-bold">${{ number_format($override->price_override_cents / 100, 2) }}</span>
                                        @else
                                            <span class="text-muted">Default Price</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($override->active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>@humanDateTime($override->created_at)</td>
                                    <td>
                                        <x-crud-actions :model="$override"/>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No operator plan overrides found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <x-pagination :models="$overrides" :appends="request()->query()"/>
                </div>
            </div>
        </div>
    </div>
@endsection
