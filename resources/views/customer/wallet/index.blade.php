
@extends('layouts.customer')

@section('content')

<main class="wallet-page">

    <div class="wallet-heading">
        <h1>My Wallet</h1>
        <p>Manage your balance and transactions.</p>
    </div>

    @if(session('success'))
        <div class="wallet-alert wallet-success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="wallet-alert wallet-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="wallet-alert wallet-error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="wallet-grid">

        <section class="wallet-card balance-card">
            <div>
                <p>Available Wallet Balance</p>
                <h2>{{ number_format($wallet->balance ?? 0) }} RWF</h2>
            </div>

            <div class="balance-icon">
                <i class="fa-solid fa-wallet"></i>
            </div>
        </section>

        <section class="wallet-card">
            <h2>Add Money</h2>

            <form action="{{ url('/wallet/deposit') }}"
                  method="POST"
                  class="wallet-form">

                @csrf

                <label for="amount">Amount (RWF)</label>

                <input
                    type="number"
                    id="amount"
                    name="amount"
                    min="100"
                    step="1"
                    value="{{ old('amount') }}"
                    placeholder="Enter amount"
                    required
                >

                <button type="submit" class="wallet-button">
                    <i class="fa-solid fa-plus"></i>
                    Add Money to Wallet
                </button>
            </form>
        </section>

    </div>

    <section class="wallet-card">

        <div class="transaction-heading">
            <h2>Transaction History</h2>
        </div>

        @forelse($transactions as $transaction)

            <div class="transaction-row">

                <div class="transaction-info">
                    <strong>
                        @if($transaction->type == 'credit')
                            <i class="fa-solid fa-circle-arrow-down credit"></i>
                            Money Added
                        @else
                            <i class="fa-solid fa-circle-arrow-up debit"></i>
                            Payment
                        @endif
                    </strong>

                    <p>{{ $transaction->description }}</p>

                    <small>
                        {{ \Carbon\Carbon::parse($transaction->created_at)->format('d M Y, h:i A') }}
                    </small>
                </div>

                <div class="transaction-amount {{ $transaction->type == 'credit' ? 'credit' : 'debit' }}">
                    {{ $transaction->type == 'credit' ? '+' : '-' }}
                    {{ number_format($transaction->amount) }} RWF
                </div>

            </div>

        @empty

            <div class="empty-transactions">
                <i class="fa-solid fa-receipt"></i>
                <p>No transactions yet.</p>
            </div>

        @endforelse

    </section>

</main>

@endsection
