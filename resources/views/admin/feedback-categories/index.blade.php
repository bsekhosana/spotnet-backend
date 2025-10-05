@extends('layouts.admin')

@section('page_title', 'Feedback Categories')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-comments"></i></div>
                            Feedback Categories
                        </h1>
                        <div class="page-header-subtitle">
                            Listing all feedback categories
                        </div>
                    </div>
                    <div class="col-12 col-xl-auto mt-4">
                        <a class="btn btn-light" href="{{ route('admin.feedback-categories.create') }}"><i class="fas fa-fw fa-plus me-1"></i> Add Category</a>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <x-search-form
                    searchPlaceholder="Search feedback categories..."
                    :searchValue="request('search')"
                    :filters="[
                        [
                            'name' => 'active',
                            'type' => 'select',
                            'placeholder' => 'Status',
                            'options' => [
                                'yes' => 'Active',
                                'no' => 'Inactive'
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
                                <th scope="col">Name</th>
                                <th scope="col">Sort Order</th>
                                <th scope="col">Active</th>
                                <th scope="col">Created At</th>
                                <th scope="col" width="140">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                                <tr>
                                    <td class="font-mono">{{ $category->id }}</td>
                                    <td>{{ $category->name }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $category->sort_order }}</span>
                                    </td>
                                    <td>
                                        @if($category->active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>@humanDateTime($category->created_at)</td>
                                    <td>
                                        <x-crud-actions :model="$category"/>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No feedback categories found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <x-pagination :models="$categories" :appends="request()->query()"/>
                </div>
            </div>
        </div>
    </div>
@endsection
