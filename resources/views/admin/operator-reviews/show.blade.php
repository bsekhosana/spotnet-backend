@extends('layouts.admin')

@section('page_title', 'View Operator Review')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-eye"></i></div>
                            View Operator Review
                        </h1>
                        <div class="page-header-subtitle">
                            Review for: {{ $operatorReview->operator->name ?? 'Unknown Operator' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xl px-4 mt-n10">
        <div class="card">
            <div class="card-header">Operator Review Details</div>
            <div class="card-body">
                <form class="needs-validation">

                    <x-readonly.text label="ID" key="id" :value="$operatorReview->id"/>

                    <x-readonly.text label="Operator" key="operator" :value="$operatorReview->operator->name ?? 'N/A'"/>

                    <div class="row">
                        <div class="col-xl-2">
                            <label class="form-label">Rating</label>
                        </div>
                        <div class="col-xl-10">
                            <div class="d-flex align-items-center">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $operatorReview->rating ? 'text-warning' : 'text-muted' }} fa-lg"></i>
                                @endfor
                                <span class="ms-3 h5 mb-0">{{ $operatorReview->rating }}/5</span>
                            </div>
                        </div>
                    </div>

                    @if($operatorReview->review_text)
                        <div class="row">
                            <div class="col-xl-2">
                                <label class="form-label">Review Text</label>
                            </div>
                            <div class="col-xl-10">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        {{ $operatorReview->review_text }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <x-readonly.text label="Linked Feedback" key="feedback" :value="$operatorReview->feedback ? 'Feedback #' . $operatorReview->feedback->id : 'None'"/>

                    <x-readonly.text label="Public Review" key="is_public" :value="$operatorReview->is_public ? 'Yes' : 'No'"/>

                    <x-readonly.datetime label="Created At" key="created_at" :value="$operatorReview->created_at"/>

                    <x-readonly.datetime label="Updated At" key="updated_at" :value="$operatorReview->updated_at"/>

                    <div class="row">
                        <div class="offset-xl-2 col-xl-8">
                            <a href="{{ route('admin.operator-reviews.index') }}" class="me-1 btn btn-secondary">
                                <i class="fas fa-fw fa-arrow-left me-1"></i> Back
                            </a>
                            <a href="{{ route('admin.operator-reviews.edit', $operatorReview) }}" class="me-1 btn btn-primary">
                                <i class="fas fa-fw fa-pencil-alt me-1"></i> Edit
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
