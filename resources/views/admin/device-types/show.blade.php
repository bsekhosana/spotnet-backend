@extends('layouts.admin')

@section('page_title', 'View Device Type')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-eye"></i></div>
                            View Device Type
                        </h1>
                        <div class="page-header-subtitle">
                            Viewing device type: {{ $deviceType->label }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xl px-4 mt-n10">
        <div class="card">
            <div class="card-header">Device Type Details</div>
            <div class="card-body">
                <form class="needs-validation">

                    <x-readonly.text label="ID" key="id" :value="$deviceType->id"/>

                    <x-readonly.text label="Code" key="code" :value="$deviceType->code"/>

                    <x-readonly.text label="Label" key="label" :value="$deviceType->label"/>

                    <x-readonly.text label="Active" key="active" :value="$deviceType->active ? 'Yes' : 'No'"/>

                    <x-readonly.text label="Devices Count" key="devices_count" :value="$deviceType->devices_count"/>

                    <x-readonly.datetime label="Created At" key="created_at" :value="$deviceType->created_at"/>

                    <x-readonly.datetime label="Updated At" key="updated_at" :value="$deviceType->updated_at"/>

                    <div class="row">
                        <div class="offset-xl-2 col-xl-8">
                            <a href="{{ route('admin.device-types.index') }}" class="me-1 btn btn-secondary">
                                <i class="fas fa-fw fa-arrow-left me-1"></i> Back
                            </a>
                            <a href="{{ route('admin.device-types.edit', $deviceType) }}" class="me-1 btn btn-primary">
                                <i class="fas fa-fw fa-pencil-alt me-1"></i> Edit
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
