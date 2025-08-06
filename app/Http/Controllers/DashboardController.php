<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\CorrespondenceLetter;
use App\Models\FinancialTransaction;
use App\Models\Resident;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        // Resident statistics
        $residentStats = [
            'total_residents' => Resident::count(),
            'active_residents' => Resident::active()->count(),
            'head_of_family' => Resident::where('family_status', 'head_of_family')->count(),
            'family_members' => Resident::where('family_status', 'family_member')->count(),
        ];

        // Demographics by gender
        $genderStats = Resident::select('gender', DB::raw('count(*) as count'))
            ->groupBy('gender')
            ->get();

        // Age groups (SQLite compatible)
        $today = now();
        $ageGroups = [
            '0-17' => Resident::whereBetween('date_of_birth', [
                $today->copy()->subYears(17)->format('Y-m-d'),
                $today->format('Y-m-d')
            ])->count(),
            '18-39' => Resident::whereBetween('date_of_birth', [
                $today->copy()->subYears(39)->format('Y-m-d'),
                $today->copy()->subYears(18)->format('Y-m-d')
            ])->count(),
            '40-59' => Resident::whereBetween('date_of_birth', [
                $today->copy()->subYears(59)->format('Y-m-d'),
                $today->copy()->subYears(40)->format('Y-m-d')
            ])->count(),
            '60+' => Resident::where('date_of_birth', '<', $today->copy()->subYears(60)->format('Y-m-d'))->count(),
        ];

        // Financial summary
        $financialStats = [
            'total_income' => FinancialTransaction::income()->sum('amount'),
            'total_expense' => FinancialTransaction::expense()->sum('amount'),
            'current_balance' => FinancialTransaction::income()->sum('amount') - FinancialTransaction::expense()->sum('amount'),
            'this_month_income' => FinancialTransaction::income()
                ->whereMonth('transaction_date', date('m'))
                ->whereYear('transaction_date', date('Y'))
                ->sum('amount'),
            'this_month_expense' => FinancialTransaction::expense()
                ->whereMonth('transaction_date', date('m'))
                ->whereYear('transaction_date', date('Y'))
                ->sum('amount'),
        ];

        // Correspondence statistics
        $correspondenceStats = [
            'total_letters' => CorrespondenceLetter::count(),
            'issued_letters' => CorrespondenceLetter::issued()->count(),
            'domicile_letters' => CorrespondenceLetter::where('letter_type', 'domicile')->count(),
            'event_permit_letters' => CorrespondenceLetter::where('letter_type', 'event_permit')->count(),
            'introduction_letters' => CorrespondenceLetter::where('letter_type', 'introduction')->count(),
        ];

        // Recent activities
        $recentResidents = Resident::latest()->take(5)->get();
        $recentTransactions = FinancialTransaction::latest('transaction_date')->take(5)->get();
        $recentLetters = CorrespondenceLetter::with('resident')->latest('issue_date')->take(5)->get();

        return Inertia::render('dashboard', [
            'residentStats' => $residentStats,
            'genderStats' => $genderStats,
            'ageGroups' => $ageGroups,
            'financialStats' => $financialStats,
            'correspondenceStats' => $correspondenceStats,
            'recentResidents' => $recentResidents,
            'recentTransactions' => $recentTransactions,
            'recentLetters' => $recentLetters,
        ]);
    }
}