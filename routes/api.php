
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Expense;

// List all expenses
Route::get('/expenses', function (Request $request) {
    $query = Expense::query();

    if ($request->filled('search')) {
        $query->where('description', 'like', '%' . $request->search . '%');
    }

    if ($request->filled('expense_type')) {
        $query->where('expense_type', $request->expense_type);
    }

    return response()->json([
        'success' => true,
        'message' => 'Expenses retrieved successfully.',
        'data' => $query->latest()->get(),
    ], 200);
});

// View one expense
Route::get('/expenses/{expense}', function (Expense $expense) {
    return response()->json([
        'success' => true,
        'message' => 'Expense retrieved successfully.',
        'data' => $expense,
    ], 200);
});

// Create an expense
Route::post('/expenses', function (Request $request) {
    $validated = $request->validate([
        'date' => 'required|date',
        'cost' => 'required|numeric|min:0',
        'description' => 'required|string|max:255',
        'expense_type' => 'required|in:Travel,Food,Other',
    ]);

    $expense = Expense::create($validated);

    return response()->json([
        'success' => true,
        'message' => 'Expense created successfully.',
        'data' => $expense,
    ], 201);
});

// Update an expense
Route::put('/expenses/{expense}', function (Request $request, Expense $expense) {
    $validated = $request->validate([
        'date' => 'sometimes|required|date',
        'cost' => 'sometimes|required|numeric|min:0',
        'description' => 'sometimes|required|string|max:255',
        'expense_type' => 'sometimes|required|in:Travel,Food,Other',
    ]);

    $expense->update($validated);

    return response()->json([
        'success' => true,
        'message' => 'Expense updated successfully.',
        'data' => $expense->fresh(),
    ], 200);
});

// Delete an expense
Route::delete('/expenses/{expense}', function (Expense $expense) {
    $expense->delete();

    return response()->json([
        'success' => true,
        'message' => 'Expense deleted successfully.',
    ], 200);
});
