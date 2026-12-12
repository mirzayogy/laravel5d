<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;

class BudgetController extends Controller
{
    public function index()
    {
        $spent = Transaction::expenseByCategory(
            now()->startOfMonth()->toDateString(),
            now()->endOfMonth()->toDateString(),
        );

        [$budgeted, $unbudgeted] = Category::where('type', 'expense')->orderBy('name')->get()
            ->partition(fn ($c) => $c->monthly_budget > 0);

        // Yang paling kritis tampil paling atas
        $budgets = $budgeted
            ->map(fn ($c) => ['category' => $c] + $c->budgetStatus($spent[$c->id] ?? 0))
            ->sortByDesc('pct')
            ->values();

        return view('budgets.index', [
            'budgets'    => $budgets,
            'unbudgeted' => $unbudgeted,
            'spent'      => $spent,
            'totalLimit' => $budgets->sum('limit'),
            'totalSpent' => $budgets->sum('spent'),
        ]);
    }
}
