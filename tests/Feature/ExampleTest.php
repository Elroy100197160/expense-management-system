
<?php

use App\Models\Expense;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// WEB APPLICATION TESTS

test('the expenses page loads successfully', function () {
    $response = $this->get('/expenses');

    $response->assertStatus(200);
});

test('an expense can be created through the web form', function () {
    $response = $this->post('/expenses', [
        'date' => '2026-09-19',
        'cost' => 25.50,
        'description' => 'Test Expense',
        'expense_type' => 'Food',
    ]);

    $response->assertRedirect('/expenses');

    $this->assertDatabaseHas('expenses', [
        'description' => 'Test Expense',
        'expense_type' => 'Food',
    ]);
});

// REST API TESTS

test('the API returns a list of expenses', function () {
    Expense::create([
        'date' => '2026-09-19',
        'cost' => 500,
        'description' => 'API List Test',
        'expense_type' => 'Food',
    ]);

    $response = $this->getJson('/api/expenses');

    $response->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonFragment([
            'description' => 'API List Test',
        ]);
});

test('the API returns an individual expense', function () {
    $expense = Expense::create([
        'date' => '2026-09-19',
        'cost' => 850,
        'description' => 'Bus Travel',
        'expense_type' => 'Travel',
    ]);

    $response = $this->getJson('/api/expenses/' . $expense->id);

    $response->assertStatus(200)
        ->assertJsonPath('data.id', $expense->id)
        ->assertJsonPath('data.description', 'Bus Travel');
});

test('the API can create an expense', function () {
    $response = $this->postJson('/api/expenses', [
        'date' => '2026-12-09',
        'cost' => 1250,
        'description' => 'Automated API Test',
        'expense_type' => 'Other',
    ]);

    $response->assertStatus(201)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.description', 'Automated API Test');

    $this->assertDatabaseHas('expenses', [
        'description' => 'Automated API Test',
        'expense_type' => 'Other',
    ]);
});

test('the API can update an expense', function () {
    $expense = Expense::create([
        'date' => '2026-09-19',
        'cost' => 850,
        'description' => 'Original Expense',
        'expense_type' => 'Travel',
    ]);

    $response = $this->putJson('/api/expenses/' . $expense->id, [
        'description' => 'Updated Expense',
        'cost' => 1500,
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('data.description', 'Updated Expense')
        ->assertJsonPath('data.cost', 1500);

    $this->assertDatabaseHas('expenses', [
        'id' => $expense->id,
        'description' => 'Updated Expense',
        'cost' => 1500,
    ]);
});

test('the API can delete an expense', function () {
    $expense = Expense::create([
        'date' => '2026-09-19',
        'cost' => 400,
        'description' => 'Expense to Delete',
        'expense_type' => 'Food',
    ]);

    $response = $this->deleteJson('/api/expenses/' . $expense->id);

    $response->assertStatus(200)
        ->assertJsonPath('success', true);

    $this->assertDatabaseMissing('expenses', [
        'id' => $expense->id,
    ]);
});

test('the API validates expense creation fields', function () {
    $response = $this->postJson('/api/expenses', [
        'date' => '',
        'cost' => -100,
        'description' => '',
        'expense_type' => 'Invalid',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors([
            'date',
            'cost',
            'description',
            'expense_type',
        ]);
});
