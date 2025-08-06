<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFinancialTransactionRequest;
use App\Models\FinancialTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class FinancialTransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = FinancialTransaction::query();

        // Apply date range filter
        if ($request->filled('start_date')) {
            $query->where('transaction_date', '>=', $request->get('start_date'));
        }

        if ($request->filled('end_date')) {
            $query->where('transaction_date', '<=', $request->get('end_date'));
        }

        // Apply type filter
        if ($request->filled('type')) {
            $query->where('type', $request->get('type'));
        }

        // Apply category filter
        if ($request->filled('category')) {
            $query->where('category', $request->get('category'));
        }

        $transactions = $query->latest('transaction_date')->paginate(10)->withQueryString();

        // Get summary statistics
        $summary = [
            'total_income' => FinancialTransaction::income()->sum('amount'),
            'total_expense' => FinancialTransaction::expense()->sum('amount'),
            'current_balance' => FinancialTransaction::income()->sum('amount') - FinancialTransaction::expense()->sum('amount'),
        ];

        // Get categories for filter
        $categories = FinancialTransaction::distinct('category')->pluck('category');
        
        return Inertia::render('financial/index', [
            'transactions' => $transactions,
            'summary' => $summary,
            'categories' => $categories,
            'filters' => $request->only(['start_date', 'end_date', 'type', 'category']),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = FinancialTransaction::distinct('category')->pluck('category');
        
        return Inertia::render('financial/create', [
            'categories' => $categories
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFinancialTransactionRequest $request)
    {
        $transaction = FinancialTransaction::create($request->validated());

        return redirect()->route('financial.show', $transaction)
            ->with('success', 'Transaksi keuangan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(FinancialTransaction $financial)
    {
        return Inertia::render('financial/show', [
            'transaction' => $financial
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FinancialTransaction $financial)
    {
        $categories = FinancialTransaction::distinct('category')->pluck('category');
        
        return Inertia::render('financial/edit', [
            'transaction' => $financial,
            'categories' => $categories
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreFinancialTransactionRequest $request, FinancialTransaction $financial)
    {
        $financial->update($request->validated());

        return redirect()->route('financial.show', $financial)
            ->with('success', 'Transaksi keuangan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FinancialTransaction $financial)
    {
        $financial->delete();

        return redirect()->route('financial.index')
            ->with('success', 'Transaksi keuangan berhasil dihapus.');
    }
}