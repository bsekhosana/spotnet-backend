@extends('layouts.admin')

@section('page_title', 'New Device Type')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-plus"></i></div>
                            New Device Type
                        </h1>
                        <div class="page-header-subtitle">
                            Adding a new device type
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xl px-4 mt-n10">
        <div class="card">
            <div class="card-header">New Device Type</div>
            <div class="card-body">
                <form class="needs-validation" method="POST" action="{{ route('admin.device-types.store') }}" autocomplete="off">
                    @csrf

                    <x-inputs.text label="Code" key="code" :value="old('code')" placeholder="e.g., android, ios, windows" required/>

                    <x-inputs.text label="Label" key="label" :value="old('label')" placeholder="e.g., Android Device, iOS Device" required/>

                    <x-inputs.checkbox label="Active" key="active" :value="old('active', true)"/>

                    <div class="row">
                        <div class="offset-xl-2 col-xl-8">
                            <button class="me-1 btn btn-primary" type="submit">
                                <i class="fas fa-fw fa-save me-1"></i> Save
                            </button>
                            <a href="{{ route('admin.device-types.index') }}" class="me-1 btn btn-secondary">
                                <i class="fas fa-fw fa-x me-1"></i> Cancel
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
