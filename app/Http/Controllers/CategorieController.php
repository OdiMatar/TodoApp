<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategorieRequest;
use App\Http\Requests\UpdateCategorieRequest;
use App\Models\Categorie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CategorieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $categorien = Auth::user()
            ->categorieen()
            ->withCount(['taken' => function($query) {
                $query->active();
            }])
            ->active()
            ->orderBy('Naam')
            ->paginate(20);

        return view('categorien.index', compact('categorien'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('categorien.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategorieRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['UserId'] = Auth::id();

        Categorie::create($validated);

        return redirect()
            ->route('categorien.index')
            ->with('success', 'Categorie succesvol aangemaakt!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Categorie $categorie): View
    {
        // Authorize user can only view their own categories
        if ($categorie->UserId !== Auth::id()) {
            abort(403, 'U heeft geen toegang tot deze categorie.');
        }

        $categorie->load(['taken' => function($query) {
            $query->active()->with('subtaken')->orderBy('AangemaaktDatum', 'desc');
        }]);

        return view('categorien.show', compact('categorie'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Categorie $categorie): View
    {
        // Authorize user can only edit their own categories
        if ($categorie->UserId !== Auth::id()) {
            abort(403, 'U heeft geen toegang tot deze categorie.');
        }

        return view('categorien.edit', compact('categorie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategorieRequest $request, Categorie $categorie): RedirectResponse
    {
        // Authorize user can only update their own categories
        if ($categorie->UserId !== Auth::id()) {
            abort(403, 'U heeft geen toegang tot deze categorie.');
        }

        $categorie->update($request->validated());

        return redirect()
            ->route('categorien.show', $categorie)
            ->with('success', 'Categorie succesvol bijgewerkt!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categorie $categorie): RedirectResponse
    {
        // Authorize user can only delete their own categories
        if ($categorie->UserId !== Auth::id()) {
            abort(403, 'U heeft geen toegang tot deze categorie.');
        }

        // Check if category has associated tasks
        $taskCount = $categorie->taken()->active()->count();
        if ($taskCount > 0) {
            return redirect()
                ->route('categorien.index')
                ->with('error', "Kan categorie niet verwijderen: er zijn nog {$taskCount} actieve taken gekoppeld.");
        }

        $categorie->update(['IsActief' => false]);

        return redirect()
            ->route('categorien.index')
            ->with('success', 'Categorie succesvol gedeactiveerd!');
    }

    /**
     * Get categories for AJAX requests (for task forms).
     */
    public function api(Request $request)
    {
        $categorien = Auth::user()
            ->actieveCategorien()
            ->orderBy('Naam')
            ->get(['Id', 'Naam', 'kleur_hex']);

        return response()->json($categorien);
    }
}