@extends('layouts.admin')

@section('page_title', 'Edit Device Type')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-pencil-alt"></i></div>
                            Edit Device Type
                        </h1>
                        <div class="page-header-subtitle">
                            Updating device type: {{ $deviceType->label }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xl px-4 mt-n10">
        <div class="card">
            <div class="card-header">Edit Device Type</div>
            <div class="card-body">
                <form class="needs-validation" method="POST" action="{{ route('admin.device-types.update', $deviceType) }}" autocomplete="off">
                    @csrf
                    @method('PUT')

                    <x-inputs.text label="Code" key="code" :value="old('code', $deviceType->code)" placeholder="e.g., android, ios, windows" required/>

                    <x-inputs.text label="Label" key="label" :value="old('label', $deviceType->label)" placeholder="e.g., Android Device, iOS Device" required/>

                    <x-inputs.checkbox label="Active" key="active" :value="old('active', $deviceType->active)"/>

                    <div class="row">
                        <div class="offset-xl-2 col-xl-8">
                            <button class="me-1 btn btn-primary" type="submit">
                                <i class="fas fa-fw fa-save me-1"></i> Update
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
