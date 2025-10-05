@extends('layouts.admin')

@section('page_title', 'View Operator Plan Override')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-eye"></i></div>
                            View Operator Plan Override
                        </h1>
                        <div class="page-header-subtitle">
                            Override for: {{ $operatorPlanOverride->operator->name ?? 'Unknown Operator' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xl px-4 mt-n10">
        <div class="card">
            <div class="card-header">Operator Plan Override Details</div>
            <div class="card-body">
                <form class="needs-validation">

                    <x-readonly.text label="ID" key="id" :value="$operatorPlanOverride->id"/>

                    <x-readonly.text label="Operator" key="operator" :value="$operatorPlanOverride->operator->name ?? 'N/A'"/>

                    <x-readonly.text label="Plan" key="plan" :value="$operatorPlanOverride->plan->name ?? 'N/A'"/>

                    <div class="row">
                        <div class="col-xl-2">
                            <label class="form-label">Original Plan Price</label>
                        </div>
                        <div class="col-xl-10">
                            <span class="h5 text-muted">${{ number_format($operatorPlanOverride->plan->price_cents / 100, 2) }}</span>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-2">
                            <label class="form-label">Override Price</label>
                        </div>
                        <div class="col-xl-10">
                            @if($operatorPlanOverride->price_override_cents)
                                <span class="h5 text-success fw-bold">${{ number_format($operatorPlanOverride->price_override_cents / 100, 2) }}</span>
                                <small class="text-muted ms-2">
                                    ({{ $operatorPlanOverride->price_override_cents > $operatorPlanOverride->plan->price_cents ? '+' : '' }}{{ number_format((($operatorPlanOverride->price_override_cents - $operatorPlanOverride->plan->price_cents) / $operatorPlanOverride->plan->price_cents) * 100, 1) }}%)
                                </small>
                            @else
                                <span class="h5 text-muted">No override (uses default price)</span>
                            @endif
                        </div>
                    </div>

                    <x-readonly.text label="Active" key="active" :value="$operatorPlanOverride->active ? 'Yes' : 'No'"/>

                    <x-readonly.datetime label="Created At" key="created_at" :value="$operatorPlanOverride->created_at"/>

                    <x-readonly.datetime label="Updated At" key="updated_at" :value="$operatorPlanOverride->updated_at"/>

                    <div class="row">
                        <div class="offset-xl-2 col-xl-8">
                            <a href="{{ route('admin.operator-plan-overrides.index') }}" class="me-1 btn btn-secondary">
                                <i class="fas fa-fw fa-arrow-left me-1"></i> Back
                            </a>
                            <a href="{{ route('admin.operator-plan-overrides.edit', $operatorPlanOverride) }}" class="me-1 btn btn-primary">
                                <i class="fas fa-fw fa-pencil-alt me-1"></i> Edit
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
