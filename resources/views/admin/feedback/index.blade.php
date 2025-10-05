@extends('layouts.admin')

@section('page_title', 'Feedback')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-comments"></i></div>
                            Customer Feedback
                        </h1>
                        <div class="page-header-subtitle">
                            Manage customer feedback and reviews
                        </div>
                    </div>
                    <div class="col-12 col-xl-auto mt-4">
                        <a class="btn btn-light" href="{{ route('admin.feedback.create') }}"><i class="fas fa-fw fa-plus me-1"></i> Add Feedback</a>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <form method="get">
                    <div class="row g-2">
                        <div class="col-md-3 col-xl-4">
                            <div class="input-group input-group-joined">
                                <span class="input-group-text">
                                    <i class="fas fa-fw fa-magnifying-glass"></i>
                                </span>
                                <input type="text" class="form-control ps-0" id="search" name="search" placeholder="Search feedback..." value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-3 col-xl-2">
                            <select id="rating" name="rating" class="form-control">
                                <option value="">All Ratings</option>
                                @for($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}" {{ request('rating') == $i ? 'selected' : '' }}>{{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-3 col-xl-2">
                            <select id="category_id" name="category_id" class="form-control">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-xl-2">
                            <select id="privacy" name="privacy" class="form-control">
                                <option value="">All Privacy</option>
                                <option value="public" {{ request('privacy') == 'public' ? 'selected' : '' }}>Public</option>
                                <option value="private" {{ request('privacy') == 'private' ? 'selected' : '' }}>Private</option>
                            </select>
                        </div>
                        <div class="col-md-3 col-xl-2 text-center">
                            <button type="submit" class="btn btn-primary-soft me-1 w-48" title="Search">
                                <i class="fas fa-fw fa-search"></i>
                            </button>
                            <a href="{{ url()->current() }}" class="btn btn-primary-soft w-48" title="Clear">
                                <i class="fas fa-fw fa-delete-left"></i>
                            </a>
                        </div>
                    </div>
                </form>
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
                                <th scope="col">Rating</th>
                                <th scope="col">Operator</th>
                                <th scope="col">Category</th>
                                <th scope="col">Message</th>
                                <th scope="col">Privacy</th>
                                <th scope="col">Contact</th>
                                <th scope="col">Created At</th>
                                <th scope="col" width="140">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($feedback as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $item->rating)
                                                    <i class="fas fa-star text-warning"></i>
                                                @else
                                                    <i class="fas fa-star text-gray-300"></i>
                                                @endif
                                            @endfor
                                            <span class="ms-2 fw-bold">{{ $item->rating }}/5</span>
                                        </div>
                                    </td>
                                    <td>
                                        @if($item->operator)
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm me-2 bg-primary text-white d-flex align-items-center justify-content-center">
                                                    <span class="fw-bold">{{ substr($item->operator->name, 0, 1) }}</span>
                                                </div>
                                                <div>
                                                    <div class="fw-bold">{{ $item->operator->name }}</div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted">Unknown</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->category)
                                            <span class="badge bg-info">{{ $item->category->name }}</span>
                                        @else
                                            <span class="text-muted">No category</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->message)
                                            <div class="text-truncate" style="max-width: 200px;" title="{{ $item->message }}">
                                                {{ Str::limit($item->message, 50) }}
                                            </div>
                                        @else
                                            <span class="text-muted">No message</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->private_to_admin)
                                            <span class="badge bg-secondary">Private</span>
                                        @else
                                            <span class="badge bg-success">Public</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->contact_phone)
                                            <span class="font-mono">{{ $item->contact_phone }}</span>
                                        @else
                                            <span class="text-muted">No contact</span>
                                        @endif
                                    </td>
                                    <td>@humanDateTime($item->created_at)</td>
                                    <td>
                                        <x-crud-actions :model="$item"/>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">No feedback found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <x-pagination :models="$feedback" :appends="$appends ?? null"/>
                </div>
            </div>
        </div>
    </div>
@endsection
