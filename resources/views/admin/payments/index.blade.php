@extends('layouts.admin')

@section('page_title', 'Payments')

@section('content')
    <header class="page-header page-header-dark bg-gradient-primary-to-secondary pb-10">
        <div class="container-xl px-4">
            <div class="page-header-content pt-4">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto mt-4">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-fw fa-credit-card"></i></div>
                            Payments
                        </h1>
                        <div class="page-header-subtitle">
                            Manage payment transactions
                        </div>
                    </div>
                    <div class="col-12 col-xl-auto mt-4">
                        <a class="btn btn-light" href="{{ route('admin.payments.create') }}"><i class="fas fa-fw fa-plus me-1"></i> Add Payment</a>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <x-search-form
                    :search-placeholder="'Search payments...'"
                    :search-value="request('search')"
                    :filters="[
                        [
                            'name' => 'payment_method',
                            'type' => 'select',
                            'placeholder' => 'All Methods',
                            'options' => ['cash' => 'Cash', 'sendcash' => 'SendCash', 'eft' => 'EFT', 'card' => 'Card']
                        ],
                        [
                            'name' => 'status',
                            'type' => 'select',
                            'placeholder' => 'All Status',
                            'options' => ['pending' => 'Pending', 'completed' => 'Completed', 'failed' => 'Failed']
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
                                <th scope="col">Amount</th>
                                <th scope="col">Method</th>
                                <th scope="col">Voucher</th>
                                <th scope="col">Operator</th>
                                <th scope="col">Status</th>
                                <th scope="col">Reference</th>
                                <th scope="col">Processed At</th>
                                <th scope="col">Created At</th>
                                <th scope="col" width="140">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payments as $payment)
                                <tr>
                                    <td>
                                        <div class="fw-bold">${{ number_format($payment->amount_cents / 100, 2) }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ ucfirst($payment->payment_method) }}</span>
                                    </td>
                                    <td>
                                        @if($payment->voucher)
                                            <a href="{{ route('admin.vouchers.show', $payment->voucher) }}" class="fw-bold">#{{ $payment->voucher->code }}</a>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($payment->voucher && $payment->voucher->operator)
                                            <a href="{{ route('admin.operators.show', $payment->voucher->operator) }}" class="fw-bold">{{ $payment->voucher->operator->name }}</a>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @switch($payment->status_key)
                                            @case('pending')
                                                <span class="badge bg-warning">Pending</span>
                                                @break
                                            @case('completed')
                                                <span class="badge bg-success">Completed</span>
                                                @break
                                            @case('failed')
                                                <span class="badge bg-danger">Failed</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">{{ ucfirst($payment->status_key) }}</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        @if($payment->reference)
                                            <span class="font-mono">{{ $payment->reference }}</span>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>@humanDateTime($payment->processed_at)</td>
                                    <td>@humanDateTime($payment->created_at)</td>
                                    <td>
                                        <x-crud-actions :model="$payment"/>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">No payments found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <x-pagination :models="$payments" :appends="$appends ?? null"/>
                </div>
            </div>
        </div>
    </div>
@endsection
