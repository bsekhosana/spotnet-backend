@extends('layouts.admin')

@section('page_title', 'Device Types')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-mobile-alt"></i></div>
                            Device Types
                        </h1>
                        <div class="page-header-subtitle">
                            Listing all device types
                        </div>
                    </div>
                    <div class="col-12 col-xl-auto mt-4">
                        <a class="btn btn-light" href="{{ route('admin.device-types.create') }}"><i class="fas fa-fw fa-plus me-1"></i> Add Device Type</a>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <x-search-form
                    searchPlaceholder="Search device types..."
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
                                <th scope="col">Code</th>
                                <th scope="col">Label</th>
                                <th scope="col">Active</th>
                                <th scope="col">Devices Count</th>
                                <th scope="col">Created At</th>
                                <th scope="col" width="140">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($deviceTypes as $deviceType)
                                <tr>
                                    <td class="font-mono">{{ $deviceType->id }}</td>
                                    <td><span class="badge bg-secondary">{{ $deviceType->code }}</span></td>
                                    <td>{{ $deviceType->label }}</td>
                                    <td>
                                        @if($deviceType->active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $deviceType->devices_count }}</span>
                                    </td>
                                    <td>@humanDateTime($deviceType->created_at)</td>
                                    <td>
                                        <x-crud-actions :model="$deviceType"/>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No device types found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <x-pagination :models="$deviceTypes" :appends="request()->query()"/>
                </div>
            </div>
        </div>
    </div>
@endsection
