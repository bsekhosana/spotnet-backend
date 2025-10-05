@extends('layouts.admin')

@section('page_title', 'Circle Settings')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-cog"></i></div>
                            Circle Settings
                        </h1>
                        <div class="page-header-subtitle">
                            Listing all circle settings
                        </div>
                    </div>
                    <div class="col-12 col-xl-auto mt-4">
                        <a class="btn btn-light" href="{{ route('admin.circle-settings.create') }}"><i class="fas fa-fw fa-plus me-1"></i> Add Circle Setting</a>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <x-search-form
                    searchPlaceholder="Search circle settings..."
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
                                <th scope="col">Key</th>
                                <th scope="col">Value</th>
                                <th scope="col">Created At</th>
                                <th scope="col" width="140">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($settings as $setting)
                                <tr>
                                    <td class="font-mono">{{ $setting->id }}</td>
                                    <td>
                                        <span class="badge bg-primary">{{ $setting->circle->name ?? 'N/A' }}</span>
                                    </td>
                                    <td><code>{{ $setting->key }}</code></td>
                                    <td>
                                        @if(is_array($setting->value))
                                            <pre class="mb-0 small">{{ json_encode($setting->value, JSON_PRETTY_PRINT) }}</pre>
                                        @else
                                            {{ $setting->value }}
                                        @endif
                                    </td>
                                    <td>@humanDateTime($setting->created_at)</td>
                                    <td>
                                        <x-crud-actions :model="$setting"/>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No circle settings found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <x-pagination :models="$settings" :appends="request()->query()"/>
                </div>
            </div>
        </div>
    </div>
@endsection
