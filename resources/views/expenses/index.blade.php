
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>Expense Management System</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 40px auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h1 {
            color: #222;
            margin: 0;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-add {
            background: #198754;
            color: white;
        }

        .btn-edit {
            background: #0d6efd;
            color: white;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
        }

        .table-container {
            background: white;
            border-radius: 8px;
            overflow-x: auto;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #212529;
            color: white;
            padding: 14px;
            text-align: left;
        }

        td {
            padding: 13px;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .actions form {
            margin: 0;
        }

        .success {
            background: #d1e7dd;
            color: #0f5132;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #777;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Expense Management System</h1>

        <a href="{{ route('expenses.create') }}" class="btn btn-add">
            + Add Expense
        </a>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Vue.js Expense Search Component -->
    <div class="search-box">
        <div id="expense-search-app">
            <expense-search></expense-search>
        </div>
    </div>

    <div class="table-container">

        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Expense Type</th>
                    <th>Cost (Rs.)</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($expenses as $expense)

                    <tr>
                        <td>
                            {{ $expense->date }}
                        </td>

                        <td>
                            {{ $expense->description }}
                        </td>

                        <td>
                            {{ $expense->expense_type }}
                        </td>

                        <td>
                            Rs. {{ number_format($expense->cost, 2) }}
                        </td>

                        <td>
                            <div class="actions">

                                <a
                                    href="{{ route('expenses.edit', $expense) }}"
                                    class="btn btn-edit"
                                >
                                    ✏️ Edit Expense
                                </a>

                                <form
                                    action="{{ route('expenses.destroy', $expense) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this expense?');"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-delete"
                                    >
                                        🗑️ Delete Expense
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="empty">
                            No expenses found.
                        </td>
                    </tr>

                @endforelse
            </tbody>
        </table>

    </div>

</div>

</body>
</html>
