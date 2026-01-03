<?php

namespace App\Http\Controllers\ChiefEditor;

use App\Http\Controllers\Controller;
use App\Models\Journal;
use App\Models\Discipline;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ChiefEditorJournalController extends Controller
{
    /**
     * Display a listing of the journals.
     */
    public function index()
    {
        $journals = Journal::with('discipline.category')
            ->orderBy('priority', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('chief-editor.journals.index', compact('journals'));
    }

    /**
     * Show the form for creating a new journal.
     */
    public function create()
    {
        $disciplines = Discipline::with('category')
            ->where('status', 'active')
            ->orderBy('name', 'asc')
            ->get();

        return view('chief-editor.journals.create', compact('disciplines'));
    }

    /**
     * Store a newly created journal in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'discipline_id' => 'required|exists:disciplines,id',
            'name' => 'required|string|max:255',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'editor_in_chief' => 'nullable|string|max:255',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'issn' => 'nullable|string|max:20',
            'e_issn' => 'nullable|string|max:20',
            'access_type' => 'required|in:full,abstract',
            'is_paid' => 'boolean',
            'status' => 'required|in:active,inactive',
            'priority' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        // Generate slug from name
        $validated['slug'] = Str::slug($validated['name']);

        // Ensure unique slug
        $originalSlug = $validated['slug'];
        $counter = 1;
        while (Journal::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('journals', 'public');
            $validated['cover_image'] = $path;
        }

        // Handle checkboxes
        $validated['is_paid'] = $request->has('is_paid') ? 1 : 0;
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        Journal::create($validated);

        return redirect()->route('chief-editor.journals.index')
            ->with('success', 'Journal created successfully!');
    }

    /**
     * Show the form for editing the specified journal.
     */
    public function edit($id)
    {
        $journal = Journal::findOrFail($id);
        $disciplines = Discipline::with('category')
            ->where('status', 'active')
            ->orderBy('name', 'asc')
            ->get();

        return view('chief-editor.journals.edit', compact('journal', 'disciplines'));
    }

    /**
     * Update the specified journal in storage.
     */
    public function update(Request $request, $id)
    {
        $journal = Journal::findOrFail($id);

        $validated = $request->validate([
            'discipline_id' => 'required|exists:disciplines,id',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:journals,slug,' . $id,
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'editor_in_chief' => 'nullable|string|max:255',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'issn' => 'nullable|string|max:20',
            'e_issn' => 'nullable|string|max:20',
            'access_type' => 'required|in:full,abstract',
            'is_paid' => 'boolean',
            'status' => 'required|in:active,inactive',
            'priority' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            // Delete old image if exists
            if ($journal->cover_image) {
                Storage::disk('public')->delete($journal->cover_image);
            }
            $path = $request->file('cover_image')->store('journals', 'public');
            $validated['cover_image'] = $path;
        }

        // Handle checkboxes
        $validated['is_paid'] = $request->has('is_paid') ? 1 : 0;
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        $journal->update($validated);

        return redirect()->route('chief-editor.journals.index')
            ->with('success', 'Journal updated successfully!');
    }

    /**
     * Remove the specified journal from storage.
     */
    public function destroy($id)
    {
        $journal = Journal::findOrFail($id);

        // Delete cover image if exists
        if ($journal->cover_image) {
            Storage::disk('public')->delete($journal->cover_image);
        }

        $journal->delete();

        return redirect()->route('chief-editor.journals.index')
            ->with('success', 'Journal deleted successfully!');
    }

    /**
     * Toggle the active status of a journal.
     */
    public function toggleStatus($id)
    {
        $journal = Journal::findOrFail($id);
        $journal->is_active = !$journal->is_active;
        $journal->save();

        $status = $journal->is_active ? 'activated' : 'deactivated';
        return redirect()->route('chief-editor.journals.index')
            ->with('success', "Journal {$status} successfully!");
    }
}
