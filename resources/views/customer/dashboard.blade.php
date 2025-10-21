@extends('layouts.app')

@section('title', 'Buy Snacks')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <h1 class="h3 mb-4">Available Snacks</h1>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        @foreach($snacks as $snack)
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-img-top bg-light text-center py-4" style="height: 200px; overflow: hidden;">
                    @if($snack->photo)
                        <img src="{{ $snack->getPhotoUrl() }}" alt="{{ $snack->name }}" 
                             style="max-height: 100%; max-width: 100%; object-fit: cover;">
                    @else
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <i class="fas fa-utensils fa-3x text-muted"></i>
                        </div>
                    @endif
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h5 class="card-title">{{ $snack->name }}</h5>
                        <span class="badge bg-{{ $snack->stock > 0 ? 'success' : 'danger' }}">
                            {{ $snack->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                        </span>
                    </div>
                    
                    <p class="card-text">
                        <strong class="h4 text-primary">KSh {{ number_format($snack->price, 2) }}</strong>
                        <br>
                        <small class="text-muted">Available: {{ $snack->stock }} items</small>
                    </p>

                    @if($snack->stock > 0)
                    <form action="{{ route('pay') }}" method="POST">
                        @csrf
                        <input type="hidden" name="snack_id" value="{{ $snack->id }}">
                        
                        <div class="mb-3">
                            <label for="quantity-{{ $snack->id }}" class="form-label">Quantity</label>
                            <input type="number" 
                                   name="quantity" 
                                   id="quantity-{{ $snack->id }}" 
                                   class="form-control" 
                                   min="1" 
                                   max="{{ $snack->stock }}" 
                                   value="1" 
                                   required
                                   onchange="updateTotal({{ $snack->id }}, {{ $snack->price }})">
                        </div>
                        
                        <div class="mb-3">
                            <label for="phone-{{ $snack->id }}" class="form-label">M-Pesa Phone Number</label>
                            <input type="text" 
                                   name="phone" 
                                   id="phone-{{ $snack->id }}" 
                                   class="form-control" 
                                   placeholder="2547XXXXXXXX" 
                                   pattern="^254[0-9]{9}$" 
                                   required
                                   value="{{ auth()->user()->phone }}">
                            <div class="form-text">Format: 2547XXXXXXXX</div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-mobile-alt me-2"></i>
                                Pay via M-Pesa - KSh 
                                <span id="total-{{ $snack->id }}">{{ number_format($snack->price, 2) }}</span>
                            </button>
                        </div>
                    </form>
                    @else
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Currently out of stock
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Recent Orders -->
    @if($payments->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">My Recent Orders</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Snack</th>
                                    <th>Quantity</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payments as $payment)
                                <tr>
                                    <td>{{ $payment->snack->name }}</td>
                                    <td>{{ $payment->quantity }}</td>
                                    <td>KSh {{ number_format($payment->amount, 2) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $payment->status == 'successful' ? 'success' : 'warning' }}">
                                            {{ ucfirst($payment->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $payment->created_at->format('M j, Y H:i') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center">
                        <a href="{{ route('payment.history') }}" class="btn btn-outline-primary">View All Orders</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<script>
function updateTotal(snackId, price) {
    const quantity = document.getElementById('quantity-' + snackId).value;
    const total = price * quantity;
    document.getElementById('total-' + snackId).textContent = total.toFixed(2);
}

// Initialize totals on page load
document.addEventListener('DOMContentLoaded', function() {
    @foreach($snacks as $snack)
        updateTotal({{ $snack->id }}, {{ $snack->price }});
    @endforeach
});
</script>
@endsection
