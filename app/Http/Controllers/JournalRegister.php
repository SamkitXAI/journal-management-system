<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use App\Models\SectionType;

class JournalRegister extends Controller
{
    public function register($slug)
    {
        // Get journal and its current issue
        $journal = Journal::where('slug', $slug)
            ->with(['issues' => function ($query) {
                $query->where('is_current', true);
            }])
            ->firstOrFail();

        return view('journals.register', compact(
            'journal'
        ));
    }
}
