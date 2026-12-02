<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuickBudgetController extends Controller
{
    private function spending(int $userId, CarbonImmutable $month): array
    {
        return Transaction::where('user_id', $userId)
            ->where('posted_on', '>=', $month->startOfMonth()->toDateString())
            ->where('posted_on', '<', $month->addMonth()->startOfMonth()->toDateString())
            ->selectRaw('category_id,
                SUM(CASE WHEN amount_cents < 0 THEN -amount_cents ELSE 0 END) AS debits,
                SUM(CASE WHEN amount_cents > 0 THEN amount_cents ELSE 0 END) AS credits')
            ->groupBy('category_id')
            ->get()
            ->mapWithKeys(fn ($row) => [
                $row->category_id ?? 'uncategorized' =>
                    max(0, (int) $row->debits - (int) $row->credits)
            ])
            ->all();
    }

    public function index(Request $request): View
    {
        $data = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
        ]);

        $month = isset($data['month'])
            ? CarbonImmutable::createFromFormat('!Y-m', $data['month'])
            : CarbonImmutable::now()->startOfMonth();

        $userId = $request->user()->id;

        $categories = Category::where('user_id', $userId)
            ->orderBy('name')->get();

        $budgets = DB::table('quick_category_budgets')
            ->where('user_id', $userId)
            ->pluck('amount_cents', 'category_id');

        $spending = $this->spending($userId, $month);

        $history = [];
        $historyMonths = 0;

        for ($i = 1; $i <= 3; $i++) {
            $previous = $month->subMonths($i);

            $hasExpenses = Transaction::where('user_id', $userId)
                ->where('amount_cents', '<', 0)
                ->where('posted_on', '>=', $previous->startOfMonth()->toDateString())
                ->where('posted_on', '<', $previous->addMonth()->startOfMonth()->toDateString())
                ->exists();

            if (!$hasExpenses) {
                continue;
            }

            $historyMonths++;

            foreach ($this->spending($userId, $previous) as $id => $amount) {
                $history[$id] = ($history[$id] ?? 0) + $amount;
            }
        }

        $rows = $categories->map(function ($category) use (
            $budgets, $spending, $history, $historyMonths
        ) {
            $id = $category->id;
            $budget = $budgets->has($id) ? (int) $budgets[$id] : null;
            $spent = (int) ($spending[$id] ?? 0);

            return [
                'id' => $id,
                'name' => $category->name,
                'color' => $category->color ?: '#9AA9BC',
                'budget' => $budget,
                'spent' => $spent,
                'remaining' => $budget === null ? null : $budget - $spent,
                'percent' => $budget === null
                    ? null
                    : ($budget > 0 ? round($spent * 100 / $budget) : ($spent > 0 ? 100 : 0)),
                'average' => $historyMonths
                    ? round(($history[$id] ?? 0) / $historyMonths)
                    : null,
            ];
        });

        $budgetTotal = $rows->sum(fn ($r) => $r['budget'] ?? 0);
        $spentTotal = $rows->sum('spent')
            + (int) ($spending['uncategorized'] ?? 0);

        $uncategorizedSpent = (int) ($spending['uncategorized'] ?? 0);
        $hasBudgets = $rows->contains(fn ($r) => $r['budget'] !== null);

        return view('quick.budget', compact(
            'month', 'rows', 'budgetTotal', 'spentTotal',
            'uncategorizedSpent', 'historyMonths', 'hasBudgets'
        ));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $userId = $request->user()->id;
        abort_unless((int) $category->user_id === (int) $userId, 404);

        $data = $request->validate([
            'amount' => ['nullable', 'regex:/^\d{1,10}(\.\d{1,2})?$/'],
        ]);

        $amount = trim((string) ($data['amount'] ?? ''));

        if ($amount === '') {
            DB::table('quick_category_budgets')
                ->where('user_id', $userId)
                ->where('category_id', $category->id)
                ->delete();

            return back()->with('status', 'Budget removed.');
        }

        [$dollars, $cents] = array_pad(explode('.', $amount, 2), 2, '');

        $amountCents = (int) $dollars * 100
            + (int) str_pad($cents, 2, '0');

        DB::table('quick_category_budgets')->updateOrInsert(
            ['user_id' => $userId, 'category_id' => $category->id],
            [
                'amount_cents' => $amountCents,
                'updated_at' => now(),
            ]
        );

        return back()->with('status', 'Monthly budget saved.');
    }
}
