<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCorrespondenceLetterRequest;
use App\Models\CorrespondenceLetter;
use App\Models\Resident;
use App\Services\LetterNumberService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CorrespondenceLetterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = CorrespondenceLetter::with('resident');

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('letter_number', 'like', "%{$search}%")
                  ->orWhere('purpose', 'like', "%{$search}%")
                  ->orWhereHas('resident', function($r) use ($search) {
                      $r->where('full_name', 'like', "%{$search}%");
                  });
            });
        }

        // Apply letter type filter
        if ($request->filled('letter_type')) {
            $query->where('letter_type', $request->get('letter_type'));
        }

        // Apply status filter
        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        $letters = $query->latest('issue_date')->paginate(10)->withQueryString();
        
        return Inertia::render('correspondence/index', [
            'letters' => $letters,
            'filters' => $request->only(['search', 'letter_type', 'status']),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $residents = Resident::active()->select('id', 'full_name', 'nik')->get();
        
        return Inertia::render('correspondence/create', [
            'residents' => $residents
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCorrespondenceLetterRequest $request)
    {
        $data = $request->validated();
        
        // Generate letter number
        $data['letter_number'] = LetterNumberService::generate($data['letter_type']);
        
        $letter = CorrespondenceLetter::create($data);

        return redirect()->route('correspondence.show', $letter)
            ->with('success', 'Surat berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(CorrespondenceLetter $correspondence)
    {
        $correspondence->load('resident');
        
        return Inertia::render('correspondence/show', [
            'letter' => $correspondence
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CorrespondenceLetter $correspondence)
    {
        $residents = Resident::active()->select('id', 'full_name', 'nik')->get();
        $correspondence->load('resident');
        
        return Inertia::render('correspondence/edit', [
            'letter' => $correspondence,
            'residents' => $residents
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreCorrespondenceLetterRequest $request, CorrespondenceLetter $correspondence)
    {
        $correspondence->update($request->validated());

        return redirect()->route('correspondence.show', $correspondence)
            ->with('success', 'Surat berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CorrespondenceLetter $correspondence)
    {
        $correspondence->delete();

        return redirect()->route('correspondence.index')
            ->with('success', 'Surat berhasil dihapus.');
    }


}