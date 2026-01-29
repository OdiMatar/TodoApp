<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaakRequest;
use App\Http\Requests\UpdateTaakRequest;
use App\Models\Taak;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaakApiController extends Controller
{
    /**
     * Display a listing of the user's tasks.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Auth::user()->taken()->with('categorie', 'subtaken')->active();

        // Filter by category if requested
        if ($request->has('category_id') && $request->category_id) {
            $query->inCategory($request->category_id);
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

        // Sorting
        $sortBy = $request->get('sort_by', 'AangemaaktDatum');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $taken = $query->paginate($request->get('per_page', 15));

        // Add completion percentage to each task
        $taken->transform(function ($taak) {
            $taak->completion_percentage = $taak->VoltooiingsPercentage;
            return $taak;
        });

        return response()->json([
            'success' => true,
            'data' => $taken,
            'message' => 'Tasks retrieved successfully'
        ]);
    }

    /**
     * Store a newly created task.
     */
    public function store(StoreTaakRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $validated['UserId'] = Auth::id();

        $taak = Taak::create($validated);
        $taak->load('categorie', 'subtaken');

        return response()->json([
            'success' => true,
            'data' => $taak,
            'message' => 'Task created successfully'
        ], 201);
    }

    /**
     * Display the specified task.
     */
    public function show(Taak $taak): JsonResponse
    {
        // Authorize user can only view their own tasks
        if ($taak->UserId !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this task'
            ], 403);
        }

        $taak->load('categorie', 'subtaken');
        $taak->completion_percentage = $taak->VoltooiingsPercentage;

        return response()->json([
            'success' => true,
            'data' => $taak,
            'message' => 'Task retrieved successfully'
        ]);
    }

    /**
     * Update the specified task.
     */
    public function update(UpdateTaakRequest $request, Taak $taak): JsonResponse
    {
        // Authorize user can only update their own tasks
        if ($taak->UserId !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this task'
            ], 403);
        }

        $taak->update($request->validated());
        $taak->load('categorie', 'subtaken');
        $taak->completion_percentage = $taak->VoltooiingsPercentage;

        return response()->json([
            'success' => true,
            'data' => $taak,
            'message' => 'Task updated successfully'
        ]);
    }

    /**
     * Soft delete the specified task.
     */
    public function destroy(Taak $taak): JsonResponse
    {
        // Authorize user can only delete their own tasks
        if ($taak->UserId !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this task'
            ], 403);
        }

        $taak->softDelete();

        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully'
        ]);
    }

    /**
     * Get user's deleted tasks (trash).
     */
    public function trash(Request $request): JsonResponse
    {
        $taken = Auth::user()->taken()
            ->with('categorie')
            ->deleted()
            ->orderBy('Verwijderd_op', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $taken,
            'message' => 'Deleted tasks retrieved successfully'
        ]);
    }

    /**
     * Restore a soft deleted task.
     */
    public function restore(int $id): JsonResponse
    {
        $taak = Auth::user()->taken()->deleted()->findOrFail($id);
        $taak->restore();

        return response()->json([
            'success' => true,
            'data' => $taak,
            'message' => 'Task restored successfully'
        ]);
    }

    /**
     * Permanently delete a task.
     */
    public function forceDelete(int $id): JsonResponse
    {
        $taak = Auth::user()->taken()->deleted()->findOrFail($id);
        $taak->delete();

        return response()->json([
            'success' => true,
            'message' => 'Task permanently deleted'
        ]);
    }

    /**
     * Mark task as completed.
     */
    public function markCompleted(Taak $taak): JsonResponse
    {
        // Authorize user can only mark their own tasks
        if ($taak->UserId !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this task'
            ], 403);
        }

        $taak->update(['Status' => Taak::STATUS_DONE]);
        $taak->load('categorie', 'subtaken');

        return response()->json([
            'success' => true,
            'data' => $taak,
            'message' => 'Task marked as completed'
        ]);
    }

    /**
     * Get task statistics for dashboard.
     */
    public function stats(): JsonResponse
    {
        $user = Auth::user();
        
        $stats = [
            'todo_count' => $user->actieveTaken()->withStatus(Taak::STATUS_TODO)->count(),
            'in_progress_count' => $user->actieveTaken()->withStatus(Taak::STATUS_IN_PROGRESS)->count(),
            'done_count' => $user->actieveTaken()->withStatus(Taak::STATUS_DONE)->count(),
            'total_active_count' => $user->actieveTaken()->count(),
            'high_priority_count' => $user->actieveTaken()
                ->withPriority(Taak::PRIORITY_HOOG)
                ->where('Status', '!=', Taak::STATUS_DONE)
                ->count(),
        ];

        $stats['completion_rate'] = $stats['total_active_count'] > 0 
            ? round(($stats['done_count'] / $stats['total_active_count']) * 100, 2)
            : 0;

        return response()->json([
            'success' => true,
            'data' => $stats,
            'message' => 'Task statistics retrieved successfully'
        ]);
    }

    /**
     * Get recent tasks.
     */
    public function recent(Request $request): JsonResponse
    {
        $limit = $request->get('limit', 10);
        
        $recentTasks = Auth::user()->actieveTaken()
            ->with('categorie')
            ->orderBy('AangemaaktDatum', 'desc')
            ->limit($limit)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $recentTasks,
            'message' => 'Recent tasks retrieved successfully'
        ]);
    }

    /**
     * Get urgent/high priority tasks.
     */
    public function urgent(Request $request): JsonResponse
    {
        $limit = $request->get('limit', 10);
        
        $urgentTasks = Auth::user()->actieveTaken()
            ->withPriority(Taak::PRIORITY_HOOG)
            ->where('Status', '!=', Taak::STATUS_DONE)
            ->with('categorie')
            ->orderBy('Einddatum', 'asc')
            ->limit($limit)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $urgentTasks,
            'message' => 'Urgent tasks retrieved successfully'
        ]);
    }
}