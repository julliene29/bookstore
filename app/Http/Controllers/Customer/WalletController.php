<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    public function index()
    {
        $wallet = DB::table('wallets')
            ->where('user_id', auth()->id())
            ->first();

        $transactions = [];

        if ($wallet) {
            $transactions = DB::table('wallet_transactions')
                ->where('wallet_id', $wallet->id)
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('customer.wallet.index', compact('wallet', 'transactions'));
    }

    public function deposit(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
        ]);

        $wallet = DB::table('wallets')
            ->where('user_id', auth()->id())
            ->first();

        if (!$wallet) {
            return back()->with('error', 'Wallet not found.');
        }

        DB::transaction(function () use ($wallet, $request) {
            DB::table('wallets')
                ->where('id', $wallet->id)
                ->increment('balance', $request->amount);

            DB::table('wallet_transactions')->insert([
                'wallet_id' => $wallet->id,
                'type' => 'credit',
                'amount' => $request->amount,
                'description' => 'Wallet deposit',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return back()->with('success', 'Money added to your wallet successfully.');
    }
}
