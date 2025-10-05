@extends('layouts.admin')

@section('page_title', 'Edit Onboarding Submission')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-pencil-alt"></i></div>
                            Edit Onboarding Submission
                        </h1>
                        <div class="page-header-subtitle">
                            Updating submission for: {{ $onboardingSubmission->operator->name ?? 'Unknown Operator' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xl px-4 mt-n10">
        <div class="card">
            <div class="card-header">Edit Onboarding Submission</div>
            <div class="card-body">
                <form class="needs-validation" method="POST" action="{{ route('admin.onboarding-submissions.update', $onboardingSubmission) }}" autocomplete="off">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-xl-6">
                            <x-inputs.select label="Operator" key="operator_id" :value="old('operator_id', $onboardingSubmission->operator_id)" required>
                                <option value="">Select Operator</option>
                                @foreach(\App\Models\Operator::orderBy('name')->get() as $operator)
                                    <option value="{{ $operator->id }}" {{ old('operator_id', $onboardingSubmission->operator_id) == $operator->id ? 'selected' : '' }}>
                                        {{ $operator->name }}
                                    </option>
                                @endforeach
                            </x-inputs.select>
                        </div>
                        <div class="col-xl-6">
                            <x-inputs.select label="Status" key="status_key" :value="old('status_key', $onboardingSubmission->status_key)" required>
                                <option value="">Select Status</option>
                                <option value="pending" {{ old('status_key', $onboardingSubmission->status_key) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ old('status_key', $onboardingSubmission->status_key) == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ old('status_key', $onboardingSubmission->status_key) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </x-inputs.select>
                        </div>
                    </div>

                    <x-inputs.textarea label="Submission Data (JSON)" key="data" :value="old('data', $onboardingSubmission->data)" placeholder='{"selfie_url": "...", "sim_proof_url": "...", "contract_url": "..."}' rows="4"/>

                    <x-inputs.textarea label="Notes" key="notes" :value="old('notes', $onboardingSubmission->notes)" placeholder="Any additional notes about this submission..." rows="3"/>

                    <div class="row">
                        <div class="offset-xl-2 col-xl-8">
                            <button class="me-1 btn btn-primary" type="submit">
                                <i class="fas fa-fw fa-save me-1"></i> Update
                            </button>
                            <a href="{{ route('admin.onboarding-submissions.index') }}" class="me-1 btn btn-secondary">
                                <i class="fas fa-fw fa-x me-1"></i> Cancel
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
