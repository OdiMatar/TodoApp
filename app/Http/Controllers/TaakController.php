<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaakRequest;
use App\Http\Requests\UpdateTaakRequest;
use App\Models\Categorie;
use App\Models\Taak;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TaakController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Auth::user()->taken()->with('categorie', 'subtaken')->active();

        // Filter by category if requested
        if ($request->has('category') && $request->category) {
            $query->inCategory($request->category);
        }

        // Filter by status if requested
        if ($request->has('status') && $request->status) {
            $query->withStatus($request->status);
        }

        // Filter by priority if requested
        if ($request->has('priority') && $request->priority) {
            $query->withPriority($request->priority);
        }

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('Titel', 'like', "%{$search}%")
                  ->orWhere('Omschrijving', 'like', "%{$search}%");
            });
        }

        $taken = $query->orderBy('AangemaaktDatum', 'desc')->paginate(20);
        $categorien = Auth::user()->actieveCategorien()->get();

        return view('taken.index', compact('taken', 'categorien'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categorien = Auth::user()->actieveCategorien()->get();
        return view('taken.create', compact('categorien'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaakRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['UserId'] = Auth::id();

        Taak::create($validated);

        return redirect()
            ->route('taken.index')
            ->with('success', 'Taak succesvol aangemaakt!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Taak $taak): View
    {
        // Authorize user can only view their own tasks
        if ($taak->UserId !== Auth::id()) {
            abort(403, 'U heeft geen toegang tot deze taak.');
        }

        $taak->load('categorie', 'subtaken');
        return view('taken.show', compact('taak'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Taak $taak): View
    {
        // Authorize user can only edit their own tasks
        if ($taak->UserId !== Auth::id()) {
            abort(403, 'U heeft geen toegang tot deze taak.');
        }

        $categorien = Auth::user()->actieveCategorien()->get();
        return view('taken.edit', compact('taak', 'categorien'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaakRequest $request, Taak $taak): RedirectResponse
    {
        // Authorize user can only update their own tasks
        if ($taak->UserId !== Auth::id()) {
            abort(403, 'U heeft geen toegang tot deze taak.');
        }

        $taak->update($request->validated());

        return redirect()
            ->route('taken.show', $taak)
            ->with('success', 'Taak succesvol bijgewerkt!');
    }

    /**
     * Soft delete the specified resource from storage.
     */
    public function destroy($id): RedirectResponse
    {
        // Find task through user relationship to ensure ownership
        $taak = Auth::user()->taken()->where('Id', $id)->firstOrFail();

        $taak->softDelete();

        return redirect()
            ->route('taken.index')
            ->with('success', 'Taak verwijderd! U kunt deze terugzetten vanuit de prullenbak.');
    }

    /**
     * Show the trash with soft deleted tasks.
     */
    public function trash(): View
    {
        $taken = Auth::user()->taken()
            ->with('categorie')
            ->deleted()
            ->orderBy('Verwijderd_op', 'desc')
            ->paginate(20);

        return view('taken.trash', compact('taken'));
    }

    /**
     * Restore a soft deleted task.
     */
    public function restore(int $id): RedirectResponse
    {
        $taak = Auth::user()->taken()->deleted()->findOrFail($id);
        $taak->restore();

        return redirect()
            ->route('taken.trash')
            ->with('success', 'Taak hersteld!');
    }

    /**
     * Permanently delete a task.
     */
    public function forceDelete(int $id): RedirectResponse
    {
        $taak = Auth::user()->taken()->deleted()->findOrFail($id);
        $taak->forceDelete();

        return redirect()
            ->route('taken.trash')
            ->with('success', 'Taak permanent verwijderd!');
    }

    /**
     * Mark task as completed.
     */
    public function markCompleted(Taak $taak): RedirectResponse
    {
        // Authorize user can only mark their own tasks
        if ($taak->UserId !== Auth::id()) {
            abort(403, 'U heeft geen toegang tot deze taak.');
        }

        $taak->update(['Status' => Taak::STATUS_DONE]);

        return back()->with('success', 'Taak gemarkeerd als voltooid!');
    }

    /**
     * Dashboard view with task overview.
     */
    public function dashboard(): View
    {
        $user = Auth::user();
        
        // Get task counts by status
        $todoCount = $user->actieveTaken()->withStatus(Taak::STATUS_TODO)->count();
        $inProgressCount = $user->actieveTaken()->withStatus(Taak::STATUS_IN_PROGRESS)->count();
        $doneCount = $user->actieveTaken()->withStatus(Taak::STATUS_DONE)->count();
        
        // Get recent tasks
        $recentTasks = $user->actieveTaken()
            ->with('categorie')
            ->orderBy('AangemaaktDatum', 'desc')
            ->limit(5)
            ->get();

        // Get high priority pending tasks
        $urgentTasks = $user->actieveTaken()
            ->withPriority(Taak::PRIORITY_HOOG)
            ->where('Status', '!=', Taak::STATUS_DONE)
            ->with('categorie')
            ->orderBy('Einddatum', 'asc')
            ->limit(5)
            ->get();

        // Get tasks by category
        $tasksByCategory = $user->actieveCategorien()
            ->withCount(['taken' => function($query) {
                $query->active();
            }])
            ->get();

        return view('dashboard', compact(
            'todoCount', 
            'inProgressCount', 
            'doneCount', 
            'recentTasks', 
            'urgentTasks', 
            'tasksByCategory'
        ));
    }
}