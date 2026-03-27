<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CommentController extends Controller
{
    public function index(Request $request, Task $task): JsonResponse
    {
        if (!$request->user()->can('view', $task)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $comments = $task->comments()
            ->with(['user:id,name', 'replies.user:id,name'])
            ->whereNull('parent_id')
            ->orderByDesc('is_pinned')
            ->orderByDesc('created_at')
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $comments
        ]);
    }

    public function store(Request $request, Task $task): JsonResponse
    {
        if (!$request->user()->can('view', $task)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'content'    => 'required|string',
            'parent_id'  => 'nullable|exists:comments,id',
            'mentions'   => 'nullable|array',
            'mentions.*' => 'exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        try {
            $data = $validator->validated();

            // Pastikan parent comment milik task yang sama
            if (!empty($data['parent_id'])) {
                $parent = Comment::where('id', $data['parent_id'])
                    ->where('task_id', $task->id)
                    ->first();

                if (!$parent) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid parent comment'
                    ], 400);
                }
            }

            $comment = Comment::create([
                'task_id'   => $task->id,
                'user_id'   => $request->user()->id,
                'parent_id' => $data['parent_id'] ?? null,
                'content'   => $data['content'],
                'is_pinned' => false
            ]);

            // Optional: handle mentions (pivot table comment_user)
            if (!empty($data['mentions'])) {
                $comment->mentions()->sync($data['mentions']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Comment added successfully',
                'data'    => $comment->load(['user:id,name', 'replies.user:id,name'])
            ], 201);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to add comment',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, Comment $comment): JsonResponse
    {
        $this->authorize('update', $comment);

        $validated = $request->validate([
            'content' => ['required', 'string']
        ]);

        // Gunakan domain method dari model
        $comment->edit($validated['content']);

        return response()->json([
            'success' => true,
            'message' => 'Comment updated successfully',
            'data' => $comment->fresh()->load('user')
        ]);
    }

    public function destroy(Request $request, Comment $comment): JsonResponse
    {
        if (!$request->user()->can('delete', $comment)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        DB::transaction(function () use ($comment) {

            // Delete replies first
            Comment::where('parent_id', $comment->id)->delete();

            $comment->delete();
        });

        return response()->json([
            'success' => true,
            'message' => 'Comment deleted successfully'
        ]);
    }

    public function pin(Request $request, Comment $comment): JsonResponse
    {
        if (!$request->user()->can('update', $comment)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $comment->update(['is_pinned' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Comment pinned successfully'
        ]);
    }

    public function unpin(Request $request, Comment $comment): JsonResponse
    {
        if (!$request->user()->can('update', $comment)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $comment->update(['is_pinned' => false]);

        return response()->json([
            'success' => true,
            'message' => 'Comment unpinned successfully'
        ]);
    }
}
