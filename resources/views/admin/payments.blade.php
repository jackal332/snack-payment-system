@extends('layouts.app')

@section('title', 'All Payments')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <h1 class="h3 mb-4">All Payments</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th>Snack</th>
                                    <th>Quantity</th>
                                    <th>Amount</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th>Receipt</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payments as $payment)
                                <tr>
                                    <td>{{ $payment->user->name }}</td>
                                    <td>{{ $payment->snack->name }}</td>
                                    <td>{{ $payment->quantity }}</td>
                                    <td>KSh {{ number_format($payment->amount, 2) }}</td>
                                    <td>{{ $payment->phone }}</td>
                                    <td>
                                        @if($payment->status == 'successful')
                                            <span class="badge bg-success">Successful</span>
                                        @elseif($payment->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @else
                                            <span class="badge bg-danger">Failed</span>
                                        @endif
                                    </td>
                                    <td>{{ $payment->mpesa_receipt ?? 'N/A' }}</td>
                                    <td>{{ $payment->created_at->format('M j, Y H:i') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $payments->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
