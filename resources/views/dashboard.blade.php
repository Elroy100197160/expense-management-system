<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Expense Dashboard</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        h1 {
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 30px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }

        .card h3 {
            margin-top: 0;
            color: #475569;
            font-size: 16px;
        }

        .amount {
            font-size: 28px;
            font-weight: bold;
            margin-top: 10px;
        }

        .buttons {
            margin-top: 30px;
        }

        .button {
            display: inline-block;
            padding: 12px 20px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-right: 10px;
        }

        .button:hover {
            background: #1d4ed8;
        }

        @media (max-width: 800px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 500px) {
            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Expense Management System</h1>

    <div class="subtitle">
        Dashboard
    </div>

    <h2>Expense Summary</h2>

    <p class="subtitle">
        View your current expense information below.
    </p>

    <div class="cards">

        <div class="card">
            <h3>Total Expenses</h3>

            <div class="amount">
                Rs. {{ number_format($totalExpenses, 2) }}
            </div>
        </div>

        <div class="card">
            <h3>Total Records</h3>

            <div class="amount">
                {{ $expenseCount }}
            </div>
        </div>

        <div class="card">
            <h3>Travel</h3>

            <div class="amount">
                Rs. {{ number_format($travelTotal, 2) }}
            </div>
        </div>

        <div class="card">
            <h3>Food</h3>

            <div class="amount">
                Rs. {{ number_format($foodTotal, 2) }}
            </div>
        </div>

        <div class="card">
            <h3>Other</h3>

            <div class="amount">
                Rs. {{ number_format($otherTotal, 2) }}
            </div>
        </div>

    </div>

    <div class="buttons">

        <a href="{{ route('expenses.index') }}" class="button">
            View All Expenses
        </a>

        <a href="{{ route('expenses.create') }}" class="button">
            + Add New Expense
        </a>

    </div>

</div>

</body>
</html>
