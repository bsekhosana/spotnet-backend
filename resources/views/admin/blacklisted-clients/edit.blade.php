@extends('layouts.admin')

@section('page_title', 'Edit Blacklisted Client')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-pencil-alt"></i></div>
                            Edit Blacklisted Client
                        </h1>
                        <div class="page-header-subtitle">
                            Updating MAC Suffix: {{ $blacklistedClient->client_mac_suffix }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xl px-4 mt-n10">
        <div class="card">
            <div class="card-header">Edit Blacklisted Client</div>
            <div class="card-body">
                <form class="needs-validation" method="POST" action="{{ route('admin.blacklisted-clients.update', $blacklistedClient) }}" autocomplete="off">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-xl-6">
                            <x-inputs.text label="Client MAC Suffix" key="client_mac_suffix" :value="old('client_mac_suffix', $blacklistedClient->client_mac_suffix)" placeholder="e.g., AB:CD:EF" maxlength="10" required/>
                            <small class="text-muted">Last 6 characters of the MAC address (e.g., AB:CD:EF)</small>
                        </div>
                        <div class="col-xl-6">
                            <x-inputs.checkbox label="Active" key="active" :value="old('active', $blacklistedClient->active)"/>
                        </div>
                    </div>

                    <x-inputs.textarea label="Reason" key="reason" :value="old('reason', $blacklistedClient->reason)" placeholder="Why is this client being blacklisted?" rows="4"/>

                    <div class="row">
                        <div class="offset-xl-2 col-xl-8">
                            <button class="me-1 btn btn-primary" type="submit">
                                <i class="fas fa-fw fa-save me-1"></i> Update
                            </button>
                            <a href="{{ route('admin.blacklisted-clients.index') }}" class="me-1 btn btn-secondary">
                                <i class="fas fa-fw fa-x me-1"></i> Cancel
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
