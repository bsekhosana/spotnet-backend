@extends('layouts.admin')

@section('page_title', 'Edit Operator')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-edit"></i></div>
                            Edit Operator
                        </h1>
                        <div class="page-header-subtitle">
                            Update operator information
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="container-xl px-4 mt-n10">
        <div class="card">
            <div class="card-header">Operator Details</div>
            <div class="card-body">
                <form action="{{ route('admin.operators.update', $operator) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       id="name" name="name" value="{{ old('name', $operator->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                       id="phone" name="phone" value="{{ old('phone', $operator->phone) }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                       id="email" name="email" value="{{ old('email', $operator->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="circle_id" class="form-label">Circle <span class="text-danger">*</span></label>
                                <select class="form-control @error('circle_id') is-invalid @enderror"
                                        id="circle_id" name="circle_id" required>
                                    <option value="">Select Circle</option>
                                    @foreach($circles as $circle)
                                        <option value="{{ $circle->id }}"
                                                {{ old('circle_id', $operator->circle_id) == $circle->id ? 'selected' : '' }}>
                                            {{ $circle->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('circle_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="pin_hash" class="form-label">PIN <span class="text-danger">*</span></label>
                                <input type="password" class="form-control @error('pin_hash') is-invalid @enderror"
                                       id="pin_hash" name="pin_hash" value="{{ old('pin_hash', $operator->pin_hash) }}" required>
                                @error('pin_hash')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status_key" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-control @error('status_key') is-invalid @enderror"
                                        id="status_key" name="status_key" required>
                                    <option value="">Select Status</option>
                                    <option value="active" {{ old('status_key', $operator->status_key) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status_key', $operator->status_key) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    <option value="suspended" {{ old('status_key', $operator->status_key) == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                </select>
                                @error('status_key')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="verified_key" class="form-label">Verification Status <span class="text-danger">*</span></label>
                                <select class="form-control @error('verified_key') is-invalid @enderror"
                                        id="verified_key" name="verified_key" required>
                                    <option value="">Select Verification Status</option>
                                    <option value="verified" {{ old('verified_key', $operator->verified_key) == 'verified' ? 'selected' : '' }}>Verified</option>
                                    <option value="pending" {{ old('verified_key', $operator->verified_key) == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="rejected" {{ old('verified_key', $operator->verified_key) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                                @error('verified_key')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="form-check mt-4">
                                    <input class="form-check-input" type="checkbox" id="premium" name="premium" value="1"
                                           {{ old('premium', $operator->premium) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="premium">
                                        Premium Operator
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="show_reviews_public" name="show_reviews_public" value="1"
                                           {{ old('show_reviews_public', $operator->show_reviews_public) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="show_reviews_public">
                                        Show Reviews Publicly
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('admin.operators.show', $operator) }}" class="btn btn-secondary me-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Operator</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
