@extends('layouts.admin')

@section('page_title', 'Edit Circle Setting')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-pencil-alt"></i></div>
                            Edit Circle Setting
                        </h1>
                        <div class="page-header-subtitle">
                            Updating circle setting: {{ $circleSetting->key }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xl px-4 mt-n10">
        <div class="card">
            <div class="card-header">Edit Circle Setting</div>
            <div class="card-body">
                <form class="needs-validation" method="POST" action="{{ route('admin.circle-settings.update', $circleSetting) }}" autocomplete="off">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-xl-6">
                            <x-inputs.select label="Circle" key="circle_id" :value="old('circle_id', $circleSetting->circle_id)" required>
                                <option value="">Select Circle</option>
                                @foreach($circles as $circle)
                                    <option value="{{ $circle->id }}" {{ old('circle_id', $circleSetting->circle_id) == $circle->id ? 'selected' : '' }}>
                                        {{ $circle->name }}
                                    </option>
                                @endforeach
                            </x-inputs.select>
                        </div>
                        <div class="col-xl-6">
                            <x-inputs.text label="Setting Key" key="key" :value="old('key', $circleSetting->key)" placeholder="e.g., max_concurrent_sessions" required/>
                        </div>
                    </div>

                    <x-inputs.textarea label="Setting Value (JSON)" key="value" :value="old('value', is_array($circleSetting->value) ? json_encode($circleSetting->value, JSON_PRETTY_PRINT) : $circleSetting->value)" placeholder='{"max_sessions": 10, "timeout": 3600}' rows="4"/>

                    <div class="row">
                        <div class="offset-xl-2 col-xl-8">
                            <button class="me-1 btn btn-primary" type="submit">
                                <i class="fas fa-fw fa-save me-1"></i> Update
                            </button>
                            <a href="{{ route('admin.circle-settings.index') }}" class="me-1 btn btn-secondary">
                                <i class="fas fa-fw fa-x me-1"></i> Cancel
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
