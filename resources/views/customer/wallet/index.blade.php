
@extends('layouts.customer')

@section('content')

<div class="customer-main">

    <div class="customer-heading">
        <h2>My Wallet</h2>
        <p>Manage your balance and transactions.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="book-card" style="padding:30px; margin-bottom:25px;">
        <p>Available Balance</p>
        <h1 style="font-size:32px; margin-top:10px;">
            {{ number_format($wallet->balance ?? 0) }} RWF
        </h1>
    </div>

    <div class="book-card" style="padding:25px; margin-bottom:25px;">
        <h3>Add Money</h3>

        <form action="{{ url('/wallet/deposit') }}" method="POST">
            @csrf

            <label>Amount (RWF)</label>
            <input type="number" name="amount" min="100"
                   placeholder="Enter amount" required>

            <button type="submit" class="btn">Add Money</button>
        </form>
    </div>

    <div class="book-card" style="padding:25px;">
        <h3>Transaction History</h3>

        @forelse($transactions as $transaction)
            <div style="display:flex; justify-content:space-between; padding:15px 0; border-bottom:1px solid #eee; gap:15px;">

                <div>
                    <strong>{{ ucfirst($transaction->type) }}</strong>
                    <p>{{ $transaction->description }}</p>
                    <small>{{ $transaction->created_at }}</small>
                </div>

                <strong>
                    {{ $transaction->type == 'credit' ? '+' : '-' }}
                    {{ number_format($transaction->amount) }} RWF
                </strong>

            </div>
        @empty
            <p>No transactions yet.</p>
        @endforelse
    </div>

</div>

@endsection
