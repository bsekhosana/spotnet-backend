@extends('layouts.admin')

@section('page_title', 'View Onboarding Submission')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-eye"></i></div>
                            View Onboarding Submission
                        </h1>
                        <div class="page-header-subtitle">
                            Submission for: {{ $onboardingSubmission->operator->name ?? 'Unknown Operator' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xl px-4 mt-n10">
        <div class="card">
            <div class="card-header">Onboarding Submission Details</div>
            <div class="card-body">
                <form class="needs-validation">

                    <x-readonly.text label="ID" key="id" :value="$onboardingSubmission->id"/>

                    <x-readonly.text label="Operator" key="operator" :value="$onboardingSubmission->operator->name ?? 'N/A'"/>

                    @php
                        $statusClass = match($onboardingSubmission->status_key) {
                            'approved' => 'success',
                            'rejected' => 'danger',
                            default => 'warning'
                        };
                    @endphp
                    <x-readonly.text label="Status" key="status" :value="ucfirst($onboardingSubmission->status_key)" :class="'text-' . $statusClass"/>

                    @if($onboardingSubmission->data)
                        <div class="row">
                            <div class="col-xl-2">
                                <label class="form-label">Submission Data</label>
                            </div>
                            <div class="col-xl-10">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <pre class="mb-0">{{ json_encode(json_decode($onboardingSubmission->data), JSON_PRETTY_PRINT) }}</pre>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($onboardingSubmission->notes)
                        <div class="row">
                            <div class="col-xl-2">
                                <label class="form-label">Notes</label>
                            </div>
                            <div class="col-xl-10">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        {{ $onboardingSubmission->notes }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <x-readonly.datetime label="Created At" key="created_at" :value="$onboardingSubmission->created_at"/>

                    <x-readonly.datetime label="Updated At" key="updated_at" :value="$onboardingSubmission->updated_at"/>

                    <div class="row">
                        <div class="offset-xl-2 col-xl-8">
                            <a href="{{ route('admin.onboarding-submissions.index') }}" class="me-1 btn btn-secondary">
                                <i class="fas fa-fw fa-arrow-left me-1"></i> Back
                            </a>
                            <a href="{{ route('admin.onboarding-submissions.edit', $onboardingSubmission) }}" class="me-1 btn btn-primary">
                                <i class="fas fa-fw fa-pencil-alt me-1"></i> Edit
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
