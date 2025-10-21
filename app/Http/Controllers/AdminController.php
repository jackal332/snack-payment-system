<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Snack;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        if (!Auth::user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized access.');
        }

        $stats = [
            'total_customers' => User::where('role', 'customer')->count(),
            'total_snacks' => Snack::count(),
            'total_revenue' => Payment::where('status', 'successful')->sum('amount'),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'total_stock' => Snack::sum('stock'),
            'total_sold_today' => Snack::sum('sold_today')
        ];

        $snacks = Snack::all();
        $recentPayments = Payment::with(['user', 'snack'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'snacks', 'recentPayments'));
    }

    public function snacks()
    {
        if (!Auth::user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized access.');
        }

        $snacks = Snack::latest()->get();
        return view('admin.snacks', compact('snacks'));
    }

    public function storeSnack(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized access.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0'
        ]);

        Snack::create($request->all());

        return redirect()->route('admin.snacks')->with('success', 'Snack added successfully');
    }

    public function updateSnack(Request $request, Snack $snack)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized access.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0'
        ]);

        $snack->update($request->all());

        return redirect()->route('admin.snacks')->with('success', 'Snack updated successfully');
    }

    public function updateStock(Request $request, Snack $snack)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized access.');
        }

        $request->validate([
            'stock' => 'required|integer|min:0'
        ]);

        $snack->updateStock($request->stock);

        return redirect()->route('admin.snacks')->with('success', 'Stock updated successfully');
    }

    public function deleteSnack(Snack $snack)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized access.');
        }

        $snack->delete();
        return redirect()->route('admin.snacks')->with('success', 'Snack deleted successfully');
    }

    public function customers()
    {
        if (!Auth::user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized access.');
        }

        $customers = User::where('role', 'customer')->latest()->get();
        return view('admin.customers', compact('customers'));
    }

    public function payments()
    {
        if (!Auth::user()->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Unauthorized access.');
        }

        $payments = Payment::with(['user', 'snack'])
            ->latest()
            ->paginate(20);

        return view('admin.payments', compact('payments'));
    }
}
