
@extends('layouts.customer')

@section('content')

<style>
.wallet-page {
    max-width: 1100px;
    margin: 40px auto;
    padding: 0 20px;
    color: #25213b;
    font-family: 'Poppins', sans-serif;
}

.wallet-heading h1 {
    font-size: 28px;
    margin-bottom: 6px;
}

.wallet-heading p {
    color: #77738a;
    margin-bottom: 28px;
}

.wallet-grid {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 25px;
    margin-bottom: 28px;
    align-items: stretch;
}

.wallet-card {
    background: #fff;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 3px 15px rgba(30,20,70,.06);
}

.balance-card {
    background: linear-gradient(135deg, #30204f, #673ab7);
    color: white;
    min-height: 190px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.balance-card p {
    color: #e1d7f7;
    font-size: 14px;
}

.balance-card h2 {
    font-size: 32px;
    margin-top: 12px;
}

.balance-icon {
    font-size: 30px;
    text-align: right;
    color: #d8c8fa;
}

.wallet-card h2 {
    font-size: 19px;
    margin-bottom: 20px;
}

.wallet-form label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 8px;
}

.wallet-form input {
    width: 100%;
    padding: 13px;
    border: 1px solid #ded9e9;
    border-radius: 8px;
    outline: none;
    font-size: 14px;
    margin-bottom: 15px;
}

.wallet-form input:focus {
    border-color: #673ab7;
}

.wallet-button {
    width: 100%;
    border: none;
    border-radius: 8px;
    padding: 13px;
    background: #673ab7;
    color: white;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
}

.wallet-button:hover {
    background: #512da8;
}

.wallet-alert {
    padding: 13px 16px;
    border-radius: 8px;
    margin-bottom: 18px;
    font-size: 14px;
}

.wallet-success {
    background: #e8f7ed;
    color: #207443;
}

.wallet-error {
    background: #ffecec;
    color: #c62828;
}

.transaction-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
}

.transaction-heading h2 {
    font-size: 20px;
}

.transaction-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 17px 0;
    border-bottom: 1px solid #eeeaf5;
}

.transaction-row:last-child {
    border-bottom: none;
}

.transaction-info strong {
    font-size: 14px;
}

.transaction-info p {
    color: #77738a;
    font-size: 13px;
    margin-top: 5px;
}

.transaction-info small {
    color: #9994a8;
    font-size: 12px;
}

.transaction-amount {
    font-weight: 700;
    white-space: nowrap;
}

.credit {
    color: #239653;
}

.debit {
    color: #d34b4b;
}

.empty-transactions {
    text-align: center;
    padding: 35px 10px;
    color: #858195;
}

.empty-transactions i {
    font-size: 30px;
    margin-bottom: 12px;
    color: #b6a4d9;
}

@media(max-width: 750px) {
    .wallet-grid {
        grid-template-columns: 1fr;
    }

    .wallet-page {
        margin-top: 25px;
    }
}

@media(max-width: 450px) {
    .transaction-row {
        align-items: flex-start;
    }

    .transaction-amount {
        font-size: 13px;
    }
}
</style>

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

        <!-- Wallet Balance -->
        <section class="wallet-card balance-card">
            <div>
                <p>Available Wallet Balance</p>

                <h2>
                    {{ number_format($wallet->balance ?? 0) }} RWF
                </h2>
            </div>

            <div class="balance-icon">
                <i class="fa-solid fa-wallet"></i>
            </div>
        </section>

        <!-- Add Money -->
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

    <!-- Transaction History -->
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
