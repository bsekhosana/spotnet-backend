@extends('layouts.admin')

@section('page_title', 'Operator Reviews')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-star"></i></div>
                            Operator Reviews
                        </h1>
                        <div class="page-header-subtitle">
                            Listing all operator reviews
                        </div>
                    </div>
                    <div class="col-12 col-xl-auto mt-4">
                        <a class="btn btn-light" href="{{ route('admin.operator-reviews.create') }}"><i class="fas fa-fw fa-plus me-1"></i> Add Review</a>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <x-search-form
                    searchPlaceholder="Search operator reviews..."
                    :searchValue="request('search')"
                    :filters="[
                        [
                            'name' => 'rating',
                            'type' => 'select',
                            'placeholder' => 'Rating',
                            'options' => [
                                '5' => '5 Stars',
                                '4' => '4 Stars',
                                '3' => '3 Stars',
                                '2' => '2 Stars',
                                '1' => '1 Star'
                            ]
                        ],
                        [
                            'name' => 'is_public',
                            'type' => 'select',
                            'placeholder' => 'Visibility',
                            'options' => [
                                'yes' => 'Public',
                                'no' => 'Private'
                            ]
                        ]
                    ]"
                />
            </div>
        </div>
    </header>
    <div class="container-xl px-4 mt-n10">
        <div class="card">
            <div class="card-body p-3">
                <div class="table-responsive">
                     <table class="table table-hover mb-0 align-middle">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Operator</th>
                                <th scope="col">Rating</th>
                                <th scope="col">Review Text</th>
                                <th scope="col">Feedback</th>
                                <th scope="col">Public</th>
                                <th scope="col">Created At</th>
                                <th scope="col" width="140">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reviews as $review)
                                <tr>
                                    <td class="font-mono">{{ $review->id }}</td>
                                    <td>
                                        <span class="badge bg-primary">{{ $review->operator->name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-muted' }}"></i>
                                            @endfor
                                            <span class="ms-2 small text-muted">({{ $review->rating }})</span>
                                        </div>
                                    </td>
                                    <td>
                                        @if($review->review_text)
                                            <span class="text-truncate d-inline-block" style="max-width: 200px;" title="{{ $review->review_text }}">
                                                {{ Str::limit($review->review_text, 50) }}
                                            </span>
                                        @else
                                            <span class="text-muted">No text</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($review->feedback)
                                            <span class="badge bg-info">Feedback #{{ $review->feedback->id }}</span>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($review->is_public)
                                            <span class="badge bg-success">Public</span>
                                        @else
                                            <span class="badge bg-secondary">Private</span>
                                        @endif
                                    </td>
                                    <td>@humanDateTime($review->created_at)</td>
                                    <td>
                                        <x-crud-actions :model="$review"/>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">No operator reviews found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <x-pagination :models="$reviews" :appends="request()->query()"/>
                </div>
            </div>
        </div>
    </div>
@endsection
