<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Snack;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function initiateStkPush(Request $request)
    {
        $request->validate([
            'snack_id' => 'required|exists:snacks,id',
            'quantity' => 'required|integer|min:1',
            'phone' => 'required|regex:/^254[0-9]{9}$/'
        ]);

        $snack = Snack::findOrFail($request->snack_id);

        // Check if snack is in stock
        if (!$snack->inStock()) {
            return redirect()->back()->with('error', 'Sorry, ' . $snack->name . ' is out of stock.');
        }

        // Check if requested quantity is available
        if ($snack->stock < $request->quantity) {
            return redirect()->back()->with('error', 'Sorry, only ' . $snack->stock . ' ' . $snack->name . ' available in stock.');
        }

        $amount = $snack->price * $request->quantity;

        // Create payment record
        $payment = Payment::create([
            'user_id' => Auth::id(),
            'snack_id' => $request->snack_id,
            'quantity' => $request->quantity,
            'amount' => $amount,
            'phone' => $request->phone,
            'status' => 'pending',
            'merchant_request_id' => 'mock_' . uniqid(),
            'checkout_request_id' => 'mock_' . uniqid()
        ]);

        // For now, simulate successful payment and reduce stock
        // In next step, we'll integrate real M-Pesa
        $payment->markAsSuccessful('MPE' . rand(1000000, 9999999));

        return redirect()->back()->with('success', 'Payment successful! ' . $request->quantity . ' ' . $snack->name . ' purchased. Stock updated.');
    }

    public function handleCallback(Request $request)
    {
        // This will handle the actual M-Pesa callback
        logger()->info('M-Pesa callback received', $request->all());
        
        return response()->json([
            'ResultCode' => 0,
            'ResultDesc' => 'Callback received successfully'
        ]);
    }

    public function paymentHistory()
    {
        $payments = Payment::where('user_id', Auth::id())
            ->with('snack')
            ->latest()
            ->paginate(10);

        return view('customer.payment-history', compact('payments'));
    }

    public function customerDashboard()
    {
        // Only show snacks that are in stock
        $snacks = Snack::where('is_active', true)
                    ->where('stock', '>', 0)
                    ->get();
                    
        $payments = Payment::where('user_id', Auth::id())
            ->with('snack')
            ->latest()
            ->take(5)
            ->get();

        return view('customer.dashboard', compact('snacks', 'payments'));
    }
}