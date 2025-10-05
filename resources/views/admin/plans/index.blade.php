@extends('layouts.admin')

@section('page_title', 'Plans')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-list-alt"></i></div>
                            Plans
                        </h1>
                        <div class="page-header-subtitle">
                            Manage service plans and pricing
                        </div>
                    </div>
                    <div class="col-12 col-xl-auto mt-4">
                        <a class="btn btn-light" href="{{ route('admin.plans.create') }}"><i class="fas fa-fw fa-plus me-1"></i> Add Plan</a>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <x-search-form
                    :search-placeholder="'Search plans...'"
                    :search-value="request('search')"
                    :filters="[
                        [
                            'name' => 'scope',
                            'type' => 'select',
                            'placeholder' => 'All Scopes',
                            'options' => ['public' => 'Public', 'private' => 'Private']
                        ],
                        [
                            'name' => 'active',
                            'type' => 'select',
                            'placeholder' => 'All Status',
                            'options' => ['yes' => 'Active', 'no' => 'Inactive']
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
                                <th scope="col">Duration</th>
                                <th scope="col">Price</th>
                                <th scope="col">Scope</th>
                                <th scope="col">Speed Limit</th>
                                <th scope="col">Status</th>
                                <th scope="col">Created At</th>
                                <th scope="col" width="140">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($plans as $plan)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-3 bg-primary text-white d-flex align-items-center justify-content-center">
                                                <i class="fas fa-list-alt"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ $plan->name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($plan->description)
                                            <div class="text-truncate" style="max-width: 200px;" title="{{ $plan->description }}">
                                                {{ Str::limit($plan->description, 50) }}
                                            </div>
                                        @else
                                            <span class="text-muted">No description</span>
                                        @endif
                                    </td>
                                    <td>{{ $plan->minutes }} minutes</td>
                                    <td>${{ number_format($plan->price_cents / 100, 2) }}</td>
                                    <td>
                                        @switch($plan->scope)
                                            @case('public')
                                                <span class="badge bg-success">Public</span>
                                                @break
                                            @case('private')
                                                <span class="badge bg-warning">Private</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">{{ ucfirst($plan->scope) }}</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        @if($plan->speed_limit_kbps)
                                            {{ $plan->speed_limit_kbps }} kbps
                                        @else
                                            <span class="text-muted">Unlimited</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($plan->active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>@humanDateTime($plan->created_at)</td>
                                    <td>
                                        <x-crud-actions :model="$plan"/>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">No plans found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <x-pagination :models="$plans" :appends="$appends ?? null"/>
                </div>
            </div>
        </div>
    </div>
@endsection
