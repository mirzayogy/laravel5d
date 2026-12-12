<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Transfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TransferController extends Controller
{
    public function index()
    {
        $transfers = Transfer::with(['fromAccount', 'toAccount'])
            ->orderByDesc('transfer_date')
            ->orderByDesc('id')
            ->paginate(15);

        return view('transfers.index', compact('transfers'));
    }

    public function create()
    {
        return view('transfers.create', ['accounts' => Account::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $ownAccount = Rule::exists('accounts', 'id')->where('user_id', $request->user()->id);
        $data = $request->validate([
            'from_account_id' => ['required', 'integer', $ownAccount],
            'to_account_id'   => ['required', 'integer', 'different:from_account_id', $ownAccount],
            'amount'          => ['required', 'numeric', 'min:0.01', 'max:9999999999999'],
            'transfer_date'   => ['required', 'date'],
            'description'     => ['nullable', 'string', 'max:255'],
        ], [
            'to_account_id.different' => 'Akun tujuan harus berbeda dengan akun asal.',
            'amount.min'              => 'Jumlah transfer minimal Rp 0,01.',
        ]);

        DB::transaction(function () use ($data) {
            $accounts = $this->lockAccounts($data['from_account_id'], $data['to_account_id']);
            $from = $accounts[$data['from_account_id']];

            if ($from->balance < $data['amount']) {
                throw ValidationException::withMessages([
                    'amount' => "Saldo {$from->name} tidak cukup (sisa Rp " . number_format($from->balance, 0, ',', '.') . ').',
                ]);
            }

            $from->decrement('balance', $data['amount']);
            $accounts[$data['to_account_id']]->increment('balance', $data['amount']);
            Transfer::create($data);
        });

        return redirect()->route('transfers.index')->with('success', 'Transfer berhasil.');
    }

    public function destroy(Transfer $transfer)
    {
        DB::transaction(function () use ($transfer) {
            $transfer = Transfer::lockForUpdate()->findOrFail($transfer->id);
            $accounts = $this->lockAccounts($transfer->from_account_id, $transfer->to_account_id);

            // Batalkan transfer: uang kembali ke akun asal
            $accounts[$transfer->from_account_id]->increment('balance', $transfer->amount);
            $accounts[$transfer->to_account_id]->decrement('balance', $transfer->amount);
            $transfer->delete();
        });

        return redirect()->route('transfers.index')->with('success', 'Transfer dibatalkan, saldo dikembalikan.');
    }

    /** Kunci kedua akun dengan urutan id yang sama (mencegah deadlock). */
    private function lockAccounts(int $a, int $b)
    {
        return Account::whereIn('id', [$a, $b])->orderBy('id')->lockForUpdate()->get()->keyBy('id');
    }
}
