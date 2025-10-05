@extends('layouts.admin')

@section('page_title', 'View Circle Setting')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-eye"></i></div>
                            View Circle Setting
                        </h1>
                        <div class="page-header-subtitle">
                            Viewing circle setting: {{ $circleSetting->key }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xl px-4 mt-n10">
        <div class="card">
            <div class="card-header">Circle Setting Details</div>
            <div class="card-body">
                <form class="needs-validation">

                    <x-readonly.text label="ID" key="id" :value="$circleSetting->id"/>

                    <x-readonly.text label="Circle" key="circle" :value="$circleSetting->circle->name ?? 'N/A'"/>

                    <x-readonly.text label="Setting Key" key="key" :value="$circleSetting->key"/>

                    <div class="row">
                        <div class="col-xl-2">
                            <label class="form-label">Setting Value</label>
                        </div>
                        <div class="col-xl-10">
                            <div class="card bg-light">
                                <div class="card-body">
                                    @if(is_array($circleSetting->value))
                                        <pre class="mb-0">{{ json_encode($circleSetting->value, JSON_PRETTY_PRINT) }}</pre>
                                    @else
                                        {{ $circleSetting->value }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <x-readonly.datetime label="Created At" key="created_at" :value="$circleSetting->created_at"/>

                    <x-readonly.datetime label="Updated At" key="updated_at" :value="$circleSetting->updated_at"/>

                    <div class="row">
                        <div class="offset-xl-2 col-xl-8">
                            <a href="{{ route('admin.circle-settings.index') }}" class="me-1 btn btn-secondary">
                                <i class="fas fa-fw fa-arrow-left me-1"></i> Back
                            </a>
                            <a href="{{ route('admin.circle-settings.edit', $circleSetting) }}" class="me-1 btn btn-primary">
                                <i class="fas fa-fw fa-pencil-alt me-1"></i> Edit
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
