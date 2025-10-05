<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Payment::with(['voucher.operator']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('payment_method', 'like', "%{$search}%")
                  ->orWhere('reference', 'like', "%{$search}%")
                  ->orWhereHas('voucher', function ($voucherQuery) use ($search) {
                      $voucherQuery->where('code', 'like', "%{$search}%");
                  })
                  ->orWhereHas('voucher.operator', function ($operatorQuery) use ($search) {
                      $operatorQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->get('payment_method'));
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status_key', $request->get('status'));
        }

        $payments = $query->orderBy('created_at', 'desc')->paginate(15);
        $payments->loadCrudRoutes(); // Load CRUD routes for each payment

        return view('admin.payments.index', compact('payments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $vouchers = Voucher::orderBy('code')->get();
        return view('admin.payments.create', compact('vouchers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'voucher_id' => 'required|exists:vouchers,id',
            'amount_cents' => 'required|integer|min:0',
            'payment_method' => 'required|string|max:50',
            'reference' => 'nullable|string|max:255',
            'status_key' => 'required|string',
            'processed_at' => 'nullable|date',
        ]);

        $payment = Payment::create($validated);

        \Alert::success('Payment created successfully!');
        return redirect()->route('admin.payments.show', $payment);
    }

    /**
     * Display the specified resource.
     */
    public function show(Payment $payment): View
    {
        $payment->load(['voucher.operator', 'voucher.plan']);
        return view('admin.payments.show', compact('payment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Payment $payment): View
    {
        $vouchers = Voucher::orderBy('code')->get();
        return view('admin.payments.edit', compact('payment', 'vouchers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'voucher_id' => 'required|exists:vouchers,id',
            'amount_cents' => 'required|integer|min:0',
            'payment_method' => 'required|string|max:50',
            'reference' => 'nullable|string|max:255',
            'status_key' => 'required|string',
            'processed_at' => 'nullable|date',
        ]);

        $payment->update($validated);

        \Alert::success('Payment updated successfully!');
        return redirect()->route('admin.payments.show', $payment);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payment $payment): RedirectResponse
    {
        $payment->delete();

        \Alert::success('Payment deleted successfully!');
        return redirect()->route('admin.payments.index');
    }
}
