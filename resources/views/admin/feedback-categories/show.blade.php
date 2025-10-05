@extends('layouts.admin')

@section('page_title', 'View Feedback Category')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-eye"></i></div>
                            View Feedback Category
                        </h1>
                        <div class="page-header-subtitle">
                            Viewing category: {{ $feedbackCategory->name }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xl px-4 mt-n10">
        <div class="card">
            <div class="card-header">Feedback Category Details</div>
            <div class="card-body">
                <form class="needs-validation">

                    <x-readonly.text label="ID" key="id" :value="$feedbackCategory->id"/>

                    <x-readonly.text label="Category Name" key="name" :value="$feedbackCategory->name"/>

                    <x-readonly.text label="Sort Order" key="sort_order" :value="$feedbackCategory->sort_order"/>

                    <x-readonly.text label="Active" key="active" :value="$feedbackCategory->active ? 'Yes' : 'No'"/>

                    <x-readonly.datetime label="Created At" key="created_at" :value="$feedbackCategory->created_at"/>

                    <x-readonly.datetime label="Updated At" key="updated_at" :value="$feedbackCategory->updated_at"/>

                    <div class="row">
                        <div class="offset-xl-2 col-xl-8">
                            <a href="{{ route('admin.feedback-categories.index') }}" class="me-1 btn btn-secondary">
                                <i class="fas fa-fw fa-arrow-left me-1"></i> Back
                            </a>
                            <a href="{{ route('admin.feedback-categories.edit', $feedbackCategory) }}" class="me-1 btn btn-primary">
                                <i class="fas fa-fw fa-pencil-alt me-1"></i> Edit
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
