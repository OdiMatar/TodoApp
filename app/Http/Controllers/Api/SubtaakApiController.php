<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubtaakRequest;
use App\Http\Requests\UpdateSubtaakRequest;
use App\Models\Subtaak;
use App\Models\Taak;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubtaakApiController extends Controller
{
    /**
     * Display a listing of subtasks for a specific task.
     */
    public function index(Taak $taak): JsonResponse
    {
        // Authorize user can only view subtasks of their own tasks
        if ($taak->UserId !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this task'
            ], 403);
        }

        $subtaken = $taak->subtaken()->active()->ordered()->get();

        return response()->json([
            'success' => true,
            'data' => $subtaken,
            'message' => 'Subtasks retrieved successfully'
        ]);
    }

    /**
     * Store a newly created subtask.
     */
    public function store(StoreSubtaakRequest $request): JsonResponse
    {
        $validated = $request->validated();
        
        // Verify the user owns the task
        $taak = Taak::findOrFail($validated['TaakId']);
        if ($taak->UserId !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this task'
            ], 403);
        }

        // Set default sorting if not provided
        if (!isset($validated['sortering'])) {
            $maxSortering = $taak->subtaken()->max('sortering') ?? -1;
            $validated['sortering'] = $maxSortering + 1;
        }

        $subtaak = Subtaak::create($validated);

        return response()->json([
            'success' => true,
            'data' => $subtaak,
            'message' => 'Subtask created successfully'
        ], 201);
    }

    /**
     * Display the specified subtask.
     */
    public function show(Subtaak $subtaak): JsonResponse
    {
        // Authorize user can only view subtasks of their own tasks
        if ($subtaak->taak->UserId !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this subtask'
            ], 403);
        }

        $subtaak->load('taak');

        return response()->json([
            'success' => true,
            'data' => $subtaak,
            'message' => 'Subtask retrieved successfully'
        ]);
    }

    /**
     * Update the specified subtask.
     */
    public function update(UpdateSubtaakRequest $request, Subtaak $subtaak): JsonResponse
    {
        // Authorize user can only update subtasks of their own tasks
        if ($subtaak->taak->UserId !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this subtask'
            ], 403);
        }

        $subtaak->update($request->validated());

        return response()->json([
            'success' => true,
            'data' => $subtaak,
            'message' => 'Subtask updated successfully'
        ]);
    }

    /**
     * Remove the specified subtask from storage.
     */
    public function destroy(Subtaak $subtaak): JsonResponse
    {
        // Authorize user can only delete subtasks of their own tasks
        if ($subtaak->taak->UserId !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this subtask'
            ], 403);
        }

        $subtaak->delete();

        return response()->json([
            'success' => true,
            'message' => 'Subtask deleted successfully'
        ]);
    }

    /**
     * Toggle the completion status of a subtask.
     */
    public function toggleCompleted(Subtaak $subtaak): JsonResponse
    {
        // Authorize user can only toggle subtasks of their own tasks
        if ($subtaak->taak->UserId !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this subtask'
            ], 403);
        }

        if ($subtaak->IsVoltooid) {
            $subtaak->markAsPending();
            $message = 'Subtask marked as pending';
        } else {
            $subtaak->markAsCompleted();
            $message = 'Subtask marked as completed';
        }

        $subtaak->refresh();

        return response()->json([
            'success' => true,
            'data' => $subtaak,
            'message' => $message
        ]);
    }

    /**
     * Update the sorting order of subtasks.
     */
    public function updateOrder(Request $request, Taak $taak): JsonResponse
    {
        // Authorize user can only reorder subtasks of their own tasks
        if ($taak->UserId !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this task'
            ], 403);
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
            return response()->json([
                'success' => false,
                'message' => 'Invalid subtask IDs provided'
            ], 400);
        }

        // Update sorting order
        foreach ($subtaskIds as $index => $subtaskId) {
            Subtaak::where('Id', $subtaskId)->update(['sortering' => $index]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Subtask order updated successfully'
        ]);
    }

    /**
     * Get subtask statistics for a task.
     */
    public function stats(Taak $taak): JsonResponse
    {
        // Authorize user can only view stats of their own tasks
        if ($taak->UserId !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this task'
            ], 403);
        }

        $totalSubtasks = $taak->subtaken()->active()->count();
        $completedSubtasks = $taak->subtaken()->active()->completed()->count();
        $pendingSubtasks = $taak->subtaken()->active()->pending()->count();

        $stats = [
            'total_subtasks' => $totalSubtasks,
            'completed_subtasks' => $completedSubtasks,
            'pending_subtasks' => $pendingSubtasks,
            'completion_percentage' => $totalSubtasks > 0 
                ? round(($completedSubtasks / $totalSubtasks) * 100, 2)
                : 0
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
            'message' => 'Subtask statistics retrieved successfully'
        ]);
    }
}