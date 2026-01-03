<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use Illuminate\Http\Request;

class JournalsController extends Controller
{
    /**
     * Display a listing of all journals
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Fetch all active journals with their discipline/category relationships
        $journals = Journal::with('discipline.category')
            ->where('is_active', true)
            ->orderBy('priority', 'asc')
            ->get();

        return view('journals.index', compact('journals'));
    }
}
