<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategorieRequest;
use App\Http\Requests\UpdateCategorieRequest;
use App\Models\Categorie;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategorieApiController extends Controller
{
    /**
     * Display a listing of user's categories.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Auth::user()->categorieen()->active();

        // Include task count if requested
        if ($request->get('include_task_count', false)) {
            $query->withCount(['taken' => function($q) {
                $q->active();
            }]);
        }

        $categorien = $query->orderBy('Naam')->get();

        return response()->json([
            'success' => true,
            'data' => $categorien,
            'message' => 'Categories retrieved successfully'
        ]);
    }

    /**
     * Store a newly created category.
     */
    public function store(StoreCategorieRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $validated['UserId'] = Auth::id();

        $categorie = Categorie::create($validated);

        return response()->json([
            'success' => true,
            'data' => $categorie,
            'message' => 'Category created successfully'
        ], 201);
    }

    /**
     * Display the specified category.
     */
    public function show(Categorie $categorie): JsonResponse
    {
        // Authorize user can only view their own categories
        if ($categorie->UserId !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this category'
            ], 403);
        }

        // Load tasks if requested
        $categorie->load(['taken' => function($query) {
            $query->active()->with('subtaken')->orderBy('AangemaaktDatum', 'desc');
        }]);

        $categorie->loadCount(['taken' => function($query) {
            $query->active();
        }]);

        return response()->json([
            'success' => true,
            'data' => $categorie,
            'message' => 'Category retrieved successfully'
        ]);
    }

    /**
     * Update the specified category.
     */
    public function update(UpdateCategorieRequest $request, Categorie $categorie): JsonResponse
    {
        // Authorize user can only update their own categories
        if ($categorie->UserId !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this category'
            ], 403);
        }

        $categorie->update($request->validated());

        return response()->json([
            'success' => true,
            'data' => $categorie,
            'message' => 'Category updated successfully'
        ]);
    }

    /**
     * Deactivate the specified category.
     */
    public function destroy(Categorie $categorie): JsonResponse
    {
        // Authorize user can only delete their own categories
        if ($categorie->UserId !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this category'
            ], 403);
        }

        // Check if category has associated active tasks
        $taskCount = $categorie->taken()->active()->count();
        if ($taskCount > 0) {
            return response()->json([
                'success' => false,
                'message' => "Cannot delete category: {$taskCount} active tasks are associated with it"
            ], 400);
        }

        $categorie->update(['IsActief' => false]);

        return response()->json([
            'success' => true,
            'message' => 'Category deactivated successfully'
        ]);
    }

    /**
     * Get category statistics.
     */
    public function stats(): JsonResponse
    {
        $categorien = Auth::user()->actieveCategorien()
            ->withCount([
                'taken as total_tasks' => function($query) {
                    $query->active();
                },
                'taken as todo_tasks' => function($query) {
                    $query->active()->where('Status', 'todo');
                },
                'taken as in_progress_tasks' => function($query) {
                    $query->active()->where('Status', 'in_progress');
                },
                'taken as done_tasks' => function($query) {
                    $query->active()->where('Status', 'done');
                }
            ])
            ->get();

        $stats = [
            'total_categories' => $categorien->count(),
            'categories_with_tasks' => $categorien->where('total_tasks', '>', 0)->count(),
            'categories' => $categorien->map(function($categorie) {
                return [
                    'id' => $categorie->Id,
                    'name' => $categorie->Naam,
                    'color' => $categorie->kleur_hex,
                    'total_tasks' => $categorie->total_tasks,
                    'todo_tasks' => $categorie->todo_tasks,
                    'in_progress_tasks' => $categorie->in_progress_tasks,
                    'done_tasks' => $categorie->done_tasks,
                    'completion_rate' => $categorie->total_tasks > 0 
                        ? round(($categorie->done_tasks / $categorie->total_tasks) * 100, 2)
                        : 0
                ];
            })
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
            'message' => 'Category statistics retrieved successfully'
        ]);
    }
}