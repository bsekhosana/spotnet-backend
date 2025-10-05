@extends('layouts.admin')

@section('page_title', 'Blacklisted Clients')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-ban"></i></div>
                            Blacklisted Clients
                        </h1>
                        <div class="page-header-subtitle">
                            Listing all blacklisted clients
                        </div>
                    </div>
                    <div class="col-12 col-xl-auto mt-4">
                        <a class="btn btn-light" href="{{ route('admin.blacklisted-clients.create') }}"><i class="fas fa-fw fa-plus me-1"></i> Add Blacklisted Client</a>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <x-search-form
                    searchPlaceholder="Search blacklisted clients..."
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
                                <th scope="col">MAC Suffix</th>
                                <th scope="col">Reason</th>
                                <th scope="col">Active</th>
                                <th scope="col">Created At</th>
                                <th scope="col" width="140">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($blacklistedClients as $client)
                                <tr>
                                    <td class="font-mono">{{ $client->id }}</td>
                                    <td><code>{{ $client->client_mac_suffix }}</code></td>
                                    <td>
                                        @if($client->reason)
                                            <span class="text-truncate d-inline-block" style="max-width: 200px;" title="{{ $client->reason }}">
                                                {{ Str::limit($client->reason, 50) }}
                                            </span>
                                        @else
                                            <span class="text-muted">No reason</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($client->active)
                                            <span class="badge bg-danger">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>@humanDateTime($client->created_at)</td>
                                    <td>
                                        <x-crud-actions :model="$client"/>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No blacklisted clients found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <x-pagination :models="$blacklistedClients" :appends="request()->query()"/>
                </div>
            </div>
        </div>
    </div>
@endsection
