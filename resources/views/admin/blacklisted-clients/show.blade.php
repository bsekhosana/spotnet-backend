@extends('layouts.admin')

@section('page_title', 'View Blacklisted Client')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-eye"></i></div>
                            View Blacklisted Client
                        </h1>
                        <div class="page-header-subtitle">
                            MAC Suffix: {{ $blacklistedClient->client_mac_suffix }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xl px-4 mt-n10">
        <div class="card">
            <div class="card-header">Blacklisted Client Details</div>
            <div class="card-body">
                <form class="needs-validation">

                    <x-readonly.text label="ID" key="id" :value="$blacklistedClient->id"/>

                    <x-readonly.text label="Client MAC Suffix" key="client_mac_suffix" :value="$blacklistedClient->client_mac_suffix"/>

                    @if($blacklistedClient->reason)
                        <div class="row">
                            <div class="col-xl-2">
                                <label class="form-label">Reason</label>
                            </div>
                            <div class="col-xl-10">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        {{ $blacklistedClient->reason }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <x-readonly.text label="Active" key="active" :value="$blacklistedClient->active ? 'Yes' : 'No'"/>

                    <x-readonly.datetime label="Created At" key="created_at" :value="$blacklistedClient->created_at"/>

                    <x-readonly.datetime label="Updated At" key="updated_at" :value="$blacklistedClient->updated_at"/>

                    <div class="row">
                        <div class="offset-xl-2 col-xl-8">
                            <a href="{{ route('admin.blacklisted-clients.index') }}" class="me-1 btn btn-secondary">
                                <i class="fas fa-fw fa-arrow-left me-1"></i> Back
                            </a>
                            <a href="{{ route('admin.blacklisted-clients.edit', $blacklistedClient) }}" class="me-1 btn btn-primary">
                                <i class="fas fa-fw fa-pencil-alt me-1"></i> Edit
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
