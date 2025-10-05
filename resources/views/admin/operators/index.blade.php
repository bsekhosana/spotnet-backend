@extends('layouts.admin')

@section('page_title', 'Operators')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-users"></i></div>
                            Operators
                        </h1>
                        <div class="page-header-subtitle">
                            Manage operators and their accounts
                        </div>
                    </div>
                    <div class="col-12 col-xl-auto mt-4">
                        <a class="btn btn-light" href="{{ route('admin.operators.create') }}"><i class="fas fa-fw fa-plus me-1"></i> Add Operator</a>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <x-search-form
                    :search-placeholder="'Search operators...'"
                    :search-value="request('search')"
                    :filters="[
                        [
                            'name' => 'status',
                            'type' => 'select',
                            'placeholder' => 'All Status',
                            'options' => ['active' => 'Active', 'inactive' => 'Inactive', 'suspended' => 'Suspended']
                        ],
                        [
                            'name' => 'circle_id',
                            'type' => 'select',
                            'placeholder' => 'All Circles',
                            'options' => $circles->pluck('name', 'id')->toArray()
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
                                <th scope="col">Phone</th>
                                <th scope="col">Email</th>
                                <th scope="col">Circle</th>
                                <th scope="col">Status</th>
                                <th scope="col">Premium</th>
                                <th scope="col">Created At</th>
                                <th scope="col" width="140">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($operators as $operator)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-3 bg-primary text-white d-flex align-items-center justify-content-center">
                                                <span class="fw-bold">{{ substr($operator->name, 0, 1) }}</span>
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ $operator->name }}</div>
                                                @if($operator->verified_key === 'verified')
                                                    <small class="text-success"><i class="fas fa-check-circle"></i> Verified</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $operator->phone }}</td>
                                    <td>{{ $operator->email }}</td>
                                    <td>{{ $operator->circle->name ?? 'N/A' }}</td>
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
                                    <td>
                                        @if($operator->premium)
                                            <span class="badge bg-warning">Premium</span>
                                        @else
                                            <span class="text-muted">Standard</span>
                                        @endif
                                    </td>
                                    <td>@humanDateTime($operator->created_at)</td>
                                    <td>
                                        <x-crud-actions :model="$operator"/>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">No operators found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <x-pagination :models="$operators" :appends="$appends ?? null"/>
                </div>
            </div>
        </div>
    </div>
@endsection
