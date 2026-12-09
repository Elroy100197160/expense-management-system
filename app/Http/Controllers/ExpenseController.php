<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::query();

        // Search by description
        if ($request->filled('search')) {
            $query->where('description', 'like', '%' . $request->search . '%');
        }

        // Filter by expense type
        if ($request->filled('expense_type')) {
            $query->where('expense_type', $request->expense_type);
        }

        $expenses = $query->latest()->get();

        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        return view('expenses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'cost' => 'required|numeric|min:0',
            'description' => 'required|string',
            'expense_type' => 'required|in:Travel,Food,Other',
        ]);

        Expense::create($request->all());

        return redirect()->route('expenses.index');
    }

    public function edit(Expense $expense)
    {
        return view('expenses.edit', compact('expense'));
    }

    public function update(Request $request, Expense $expense)
    {
        $request->validate([
            'date' => 'required|date',
            'cost' => 'required|numeric|min:0',
            'description' => 'required|string',
            'expense_type' => 'required|in:Travel,Food,Other',
        ]);

        $expense->update($request->all());

        return redirect()->route('expenses.index');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()->route('expenses.index');
    }

    public function dashboard()
    {
        $totalExpenses = Expense::sum('cost');
        $expenseCount = Expense::count();
        $travelTotal = Expense::where('expense_type', 'Travel')->sum('cost');
        $foodTotal = Expense::where('expense_type', 'Food')->sum('cost');
        $otherTotal = Expense::where('expense_type', 'Other')->sum('cost');

        return view('dashboard', compact(
            'totalExpenses',
            'expenseCount',
            'travelTotal',
            'foodTotal',
            'otherTotal'
        ));
    }
}
