<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubtaakRequest;
use App\Http\Requests\UpdateSubtaakRequest;
use App\Models\Subtaak;
use App\Models\Taak;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SubtaakController extends Controller
{
    /**
     * Display a listing of the resource (typically embedded in task view).
     */
    public function index(Taak $taak): View
    {
        // Authorize user can only view subtasks of their own tasks
        if ($taak->UserId !== Auth::id()) {
            abort(403, 'U heeft geen toegang tot deze taak.');
        }

        $subtaken = $taak->subtaken()->active()->ordered()->get();
        return view('subtaken.index', compact('taak', 'subtaken'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Taak $taak): View
    {
        // Authorize user can only create subtasks for their own tasks
        if ($taak->UserId !== Auth::id()) {
            abort(403, 'U heeft geen toegang tot deze taak.');
        }

        return view('subtaken.create', compact('taak'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSubtaakRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        
        // Verify the user owns the task
        $taak = Taak::findOrFail($validated['TaakId']);
        if ($taak->UserId !== Auth::id()) {
            abort(403, 'U heeft geen toegang tot deze taak.');
        }

        // Set default sorting if not provided
        if (!isset($validated['sortering'])) {
            $maxSortering = $taak->subtaken()->max('sortering') ?? -1;
            $validated['sortering'] = $maxSortering + 1;
        }

        Subtaak::create($validated);

        return redirect()
            ->route('taken.show', $taak)
            ->with('success', 'Subtaak succesvol aangemaakt!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Subtaak $subtaak): View
    {
        // Authorize user can only view subtasks of their own tasks
        if ($subtaak->taak->UserId !== Auth::id()) {
            abort(403, 'U heeft geen toegang tot deze subtaak.');
        }

        $subtaak->load('taak');
        return view('subtaken.show', compact('subtaak'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subtaak $subtaak): View
    {
        // Authorize user can only edit subtasks of their own tasks
        if ($subtaak->taak->UserId !== Auth::id()) {
            abort(403, 'U heeft geen toegang tot deze subtaak.');
        }

        $subtaak->load('taak');
        return view('subtaken.edit', compact('subtaak'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSubtaakRequest $request, Subtaak $subtaak): RedirectResponse
    {
        // Authorize user can only update subtasks of their own tasks
        if ($subtaak->taak->UserId !== Auth::id()) {
            abort(403, 'U heeft geen toegang tot deze subtaak.');
        }

        $subtaak->update($request->validated());

        return redirect()
            ->route('taken.show', $subtaak->taak)
            ->with('success', 'Subtaak succesvol bijgewerkt!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subtaak $subtaak): RedirectResponse
    {
        // Authorize user can only delete subtasks of their own tasks
        if ($subtaak->taak->UserId !== Auth::id()) {
            abort(403, 'U heeft geen toegang tot deze subtaak.');
        }

        $taak = $subtaak->taak;
        $subtaak->delete();

        return redirect()
            ->route('taken.show', $taak)
            ->with('success', 'Subtaak verwijderd!');
    }

    /**
     * Toggle the completion status of a subtask.
     */
    public function toggleCompleted(Subtaak $subtaak): RedirectResponse
    {
        // Authorize user can only toggle subtasks of their own tasks
        if ($subtaak->taak->UserId !== Auth::id()) {
            abort(403, 'U heeft geen toegang tot deze subtaak.');
        }

        if ($subtaak->IsVoltooid) {
            $subtaak->markAsPending();
            $message = 'Subtaak gemarkeerd als niet voltooid.';
        } else {
            $subtaak->markAsCompleted();
            $message = 'Subtaak gemarkeerd als voltooid!';
        }

        return back()->with('success', $message);
    }

    /**
     * Update the sorting order of subtasks via AJAX.
     */
    public function updateOrder(Request $request, Taak $taak)
    {
        // Authorize user can only reorder subtasks of their own tasks
        if ($taak->UserId !== Auth::id()) {
            abort(403, 'U heeft geen toegang tot deze taak.');
        }

        $request->validate([
            'subtask_ids' => 'required|array',
            'subtask_ids.*' => 'required|integer|exists:subtaken,Id'
        ]);

        $subtaskIds = $request->subtask_ids;
        
        // Verify all subtasks belong to this task
        $subtasks = Subtaak::whereIn('Id', $subtaskIds)
            ->where('TaakId', $taak->Id)
            ->get();

        if ($subtasks->count() !== count($subtaskIds)) {
            return response()->json(['error' => 'Invalid subtask IDs'], 400);
        }

        // Update sorting order
        foreach ($subtaskIds as $index => $subtaskId) {
            Subtaak::where('Id', $subtaskId)->update(['sortering' => $index]);
        }

        return response()->json(['success' => true]);
    }
}