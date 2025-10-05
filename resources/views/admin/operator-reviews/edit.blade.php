@extends('layouts.admin')

@section('page_title', 'Edit Operator Review')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-pencil-alt"></i></div>
                            Edit Operator Review
                        </h1>
                        <div class="page-header-subtitle">
                            Updating review for: {{ $operatorReview->operator->name ?? 'Unknown Operator' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xl px-4 mt-n10">
        <div class="card">
            <div class="card-header">Edit Operator Review</div>
            <div class="card-body">
                <form class="needs-validation" method="POST" action="{{ route('admin.operator-reviews.update', $operatorReview) }}" autocomplete="off">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-xl-6">
                            <x-inputs.select label="Operator" key="operator_id" :value="old('operator_id', $operatorReview->operator_id)" required>
                                <option value="">Select Operator</option>
                                @foreach(\App\Models\Operator::orderBy('name')->get() as $operator)
                                    <option value="{{ $operator->id }}" {{ old('operator_id', $operatorReview->operator_id) == $operator->id ? 'selected' : '' }}>
                                        {{ $operator->name }}
                                    </option>
                                @endforeach
                            </x-inputs.select>
                        </div>
                        <div class="col-xl-6">
                            <x-inputs.select label="Feedback (Optional)" key="feedback_id" :value="old('feedback_id', $operatorReview->feedback_id)">
                                <option value="">No feedback linked</option>
                                @foreach(\App\Models\Feedback::orderBy('created_at', 'desc')->get() as $feedback)
                                    <option value="{{ $feedback->id }}" {{ old('feedback_id', $operatorReview->feedback_id) == $feedback->id ? 'selected' : '' }}>
                                        Feedback #{{ $feedback->id }} - {{ Str::limit($feedback->message ?? 'No message', 30) }}
                                    </option>
                                @endforeach
                            </x-inputs.select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-6">
                            <label class="form-label">Rating <span class="text-danger">*</span></label>
                            <div class="d-flex align-items-center">
                                @for($i = 1; $i <= 5; $i++)
                                    <label class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="rating" value="{{ $i }}" {{ old('rating', $operatorReview->rating) == $i ? 'checked' : '' }} required>
                                        <span class="ms-1">
                                            @for($j = 1; $j <= $i; $j++)
                                                <i class="fas fa-star text-warning"></i>
                                            @endfor
                                        </span>
                                    </label>
                                @endfor
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <x-inputs.checkbox label="Public Review" key="is_public" :value="old('is_public', $operatorReview->is_public)"/>
                        </div>
                    </div>

                    <x-inputs.textarea label="Review Text" key="review_text" :value="old('review_text', $operatorReview->review_text)" placeholder="Write your review here..." rows="4"/>

                    <div class="row">
                        <div class="offset-xl-2 col-xl-8">
                            <button class="me-1 btn btn-primary" type="submit">
                                <i class="fas fa-fw fa-save me-1"></i> Update
                            </button>
                            <a href="{{ route('admin.operator-reviews.index') }}" class="me-1 btn btn-secondary">
                                <i class="fas fa-fw fa-x me-1"></i> Cancel
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
