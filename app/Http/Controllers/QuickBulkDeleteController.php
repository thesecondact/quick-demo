<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class QuickBulkDeleteController extends Controller
{
    public function destroy(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'transaction_ids' => ['required', 'array', 'min:1', 'max:500'],
            'transaction_ids.*' => ['required', 'integer', 'distinct'],
        ]);

        $ids = $data['transaction_ids'];
        $userId = $request->user()->id;

        $deleted = DB::transaction(function () use ($ids, $userId) {
            $query = Transaction::where('user_id', $userId)
                ->whereIn('id', $ids);

            $found = (clone $query)->lockForUpdate()->count();

            if ($found !== count($ids)) {
                throw ValidationException::withMessages([
                    'transaction_ids' =>
                        'One or more selected transactions are unavailable.',
                ]);
            }

            return $query->delete();
        });

        return redirect()->route('quick.index')
            ->with('status', "{$deleted} transactions deleted.");
    }
}
