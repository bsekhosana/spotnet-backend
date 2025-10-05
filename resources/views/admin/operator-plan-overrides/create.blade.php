@extends('layouts.admin')

@section('page_title', 'New Operator Plan Override')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-plus"></i></div>
                            New Operator Plan Override
                        </h1>
                        <div class="page-header-subtitle">
                            Adding a new operator plan override
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xl px-4 mt-n10">
        <div class="card">
            <div class="card-header">New Operator Plan Override</div>
            <div class="card-body">
                <form class="needs-validation" method="POST" action="{{ route('admin.operator-plan-overrides.store') }}" autocomplete="off">
                    @csrf

                    <div class="row">
                        <div class="col-xl-6">
                            <x-inputs.select label="Operator" key="operator_id" :value="old('operator_id')" required>
                                <option value="">Select Operator</option>
                                @foreach($operators as $operator)
                                    <option value="{{ $operator->id }}" {{ old('operator_id') == $operator->id ? 'selected' : '' }}>
                                        {{ $operator->name }}
                                    </option>
                                @endforeach
                            </x-inputs.select>
                        </div>
                        <div class="col-xl-6">
                            <x-inputs.select label="Plan" key="plan_id" :value="old('plan_id')" required>
                                <option value="">Select Plan</option>
                                @foreach($plans as $plan)
                                    <option value="{{ $plan->id }}" {{ old('plan_id') == $plan->id ? 'selected' : '' }}>
                                        {{ $plan->name }} - ${{ number_format($plan->price_cents / 100, 2) }}
                                    </option>
                                @endforeach
                            </x-inputs.select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-6">
                            <x-inputs.number label="Price Override (cents)" key="price_override_cents" :value="old('price_override_cents')" min="0" placeholder="Leave empty for default price"/>
                        </div>
                        <div class="col-xl-6">
                            <x-inputs.checkbox label="Active" key="active" :value="old('active', true)"/>
                        </div>
                    </div>

                    <div class="row">
                        <div class="offset-xl-2 col-xl-8">
                            <button class="me-1 btn btn-primary" type="submit">
                                <i class="fas fa-fw fa-save me-1"></i> Save
                            </button>
                            <a href="{{ route('admin.operator-plan-overrides.index') }}" class="me-1 btn btn-secondary">
                                <i class="fas fa-fw fa-x me-1"></i> Cancel
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
