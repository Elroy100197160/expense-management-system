
<template>
    <form class="expense-search" @submit.prevent="applyFilters">
        <input
            v-model="search"
            type="text"
            placeholder="Search expenses..."
            aria-label="Search expenses"
            class="search-input"
        >

        <select
            v-model="expenseType"
            aria-label="Filter by expense type"
            class="search-select"
        >
            <option value="">All Types</option>
            <option value="Travel">Travel</option>
            <option value="Food">Food</option>
            <option value="Other">Other</option>
        </select>

        <button type="submit" class="search-button">
            Search Expenses
        </button>

        <a href="/expenses" class="clear-button">
            Clear
        </a>
    </form>
</template>

<script setup>
import { ref } from 'vue';

const params = new URLSearchParams(window.location.search);

const search = ref(params.get('search') || '');
const expenseType = ref(params.get('expense_type') || '');

function applyFilters() {
    const filters = new URLSearchParams();

    if (search.value.trim()) {
        filters.set('search', search.value.trim());
    }

    if (expenseType.value) {
        filters.set('expense_type', expenseType.value);
    }

    window.location.assign(
        `/expenses${filters.toString() ? '?' + filters.toString() : ''}`
    );
}
</script>

<style scoped>
.expense-search {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.search-input,
.search-select {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
}

.search-button,
.clear-button {
    display: inline-block;
    padding: 10px 16px;
    border: none;
    border-radius: 6px;
    color: white;
    text-decoration: none;
    cursor: pointer;
    font-size: 14px;
}

.search-button {
    background: #212529;
}

.clear-button {
    background: #6c757d;
}
</style>
