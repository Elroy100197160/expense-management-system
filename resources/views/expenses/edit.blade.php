<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Expense</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }

        h1 {
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 7px;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 15px;
        }

        textarea {
            height: 100px;
            resize: vertical;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        .back {
            display: inline-block;
            margin-left: 10px;
            text-decoration: none;
            color: #555;
        }

        .errors {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .errors ul {
            margin: 0;
            padding-left: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Edit Expense</h1>

    @if ($errors->any())
        <div class="errors">
            <strong>Please fix the following errors:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('expenses.update', $expense->id) }}" method="POST">

        @csrf
        @method('PUT')

        <label>Date</label>

        <input
            type="date"
            name="date"
            value="{{ old('date', $expense->date) }}"
            required
        >

        <label>Cost (Rs.)</label>

        <input
            type="number"
            name="cost"
            step="0.01"
            min="0"
            value="{{ old('cost', $expense->cost) }}"
            required
        >

        <label>Description</label>

        <textarea
            name="description"
            required
        >{{ old('description', $expense->description) }}</textarea>

        <label>Expense Type</label>

        <select name="expense_type" required>

            <option value="Travel"
                {{ old('expense_type', $expense->expense_type) == 'Travel' ? 'selected' : '' }}>
                Travel
            </option>

            <option value="Food"
                {{ old('expense_type', $expense->expense_type) == 'Food' ? 'selected' : '' }}>
                Food
            </option>

            <option value="Other"
                {{ old('expense_type', $expense->expense_type) == 'Other' ? 'selected' : '' }}>
                Other
            </option>

        </select>

        <button type="submit">
            Update Expense
        </button>

        <a class="back" href="{{ route('expenses.index') }}">
            Cancel
        </a>

    </form>

</div>

</body>
</html>
