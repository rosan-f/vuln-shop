<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransferController extends Controller
{
    public function form()
    {
        $user = session('user');
        if (!$user) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
        }
        // Refresh balance
        $currentUser = DB::table('users')->where('id', $user['id'])->first();
        return view('transfer.form', ['user' => $currentUser]);
    }

    /**
     * CSRF disabled - transfer money without CSRF token.
     * No proper authentication check.
     */
    public function transfer(Request $request)
    {
        $user = session('user');
        if (!$user) {
            return redirect('/login');
        }

        $to = $request->input('to');
        $amount = (float) $request->input('amount');

        $sender = DB::table('users')->where('id', $user['id'])->first();
        $recipient = DB::table('users')->where('email', $to)->first();

        if (!$recipient) {
            return back()->with('error', 'Penerima tidak ditemukan');
        }

        if ($sender->balance < $amount) {
            return back()->with('error', 'Saldo tidak mencukupi');
        }

        // Direct DB update - no transaction safety
        DB::table('users')->where('id', $user['id'])->decrement('balance', $amount);
        DB::table('users')->where('id', $recipient->id)->increment('balance', $amount);

        return back()->with('success', "Transfer $amount berhasil ke {$recipient->email}!");
    }
}
