@extends('layouts.admin')

@section('page_title', 'Onboarding Submissions')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-user-check"></i></div>
                            Onboarding Submissions
                        </h1>
                        <div class="page-header-subtitle">
                            Listing all onboarding submissions
                        </div>
                    </div>
                    <div class="col-12 col-xl-auto mt-4">
                        <a class="btn btn-light" href="{{ route('admin.onboarding-submissions.create') }}"><i class="fas fa-fw fa-plus me-1"></i> Add Submission</a>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <x-search-form
                    searchPlaceholder="Search onboarding submissions..."
                    :searchValue="request('search')"
                    :filters="[
                        [
                            'name' => 'status',
                            'type' => 'select',
                            'placeholder' => 'Status',
                            'options' => [
                                'pending' => 'Pending',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected'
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
                                <th scope="col">Status</th>
                                <th scope="col">Data</th>
                                <th scope="col">Notes</th>
                                <th scope="col">Created At</th>
                                <th scope="col" width="140">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($submissions as $submission)
                                <tr>
                                    <td class="font-mono">{{ $submission->id }}</td>
                                    <td>
                                        <span class="badge bg-primary">{{ $submission->operator->name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = match($submission->status_key) {
                                                'approved' => 'bg-success',
                                                'rejected' => 'bg-danger',
                                                default => 'bg-warning'
                                            };
                                        @endphp
                                        <span class="badge {{ $statusClass }}">{{ ucfirst($submission->status_key) }}</span>
                                    </td>
                                    <td>
                                        @if($submission->data)
                                            <span class="badge bg-info">{{ count(json_decode($submission->data, true) ?? []) }} fields</span>
                                        @else
                                            <span class="text-muted">No data</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($submission->notes)
                                            <span class="text-truncate d-inline-block" style="max-width: 150px;" title="{{ $submission->notes }}">
                                                {{ Str::limit($submission->notes, 30) }}
                                            </span>
                                        @else
                                            <span class="text-muted">No notes</span>
                                        @endif
                                    </td>
                                    <td>@humanDateTime($submission->created_at)</td>
                                    <td>
                                        <x-crud-actions :model="$submission"/>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No onboarding submissions found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <x-pagination :models="$submissions" :appends="request()->query()"/>
                </div>
            </div>
        </div>
    </div>
@endsection
