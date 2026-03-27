<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AttachmentController extends Controller
{
    public function index(Request $request, Task $task): JsonResponse
    {
        $this->authorize('view', $task);

        $attachments = $task->attachments()
            ->with('user:id,name,email')
            ->latest()
            ->paginate($request->integer('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $attachments
        ]);
    }

    public function store(Request $request, Task $task): JsonResponse
    {
        $this->authorize('update', $task);

        $validated = $request->validate([
            'file'    => ['required', 'file', 'max:10240'],
            'comment' => ['nullable', 'string']
        ]);

        $file = $validated['file'];

        DB::beginTransaction();

        try {
            // Simpan ke disk 'public' agar bisa diakses publik
            $path = $file->storePublicly("attachments/{$task->id}", 'public');
            
            Log::info('File uploaded to public disk', [
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize()
            ]);

            $attachment = Attachment::create([
                'task_id'           => $task->id,
                'user_id'           => $request->user()->id,
                'path'              => $path,
                'original_filename' => $file->getClientOriginalName(),
                'mime_type'         => $file->getMimeType(),
                'size'              => $file->getSize(),
                'comment'           => $validated['comment'] ?? null,
                'download_count'    => 0,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'File uploaded successfully',
                'data'    => $attachment->load('user:id,name,email')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Upload failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Upload failed: ' . $e->getMessage(),
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function show(Request $request, Attachment $attachment): JsonResponse
    {
        $this->authorize('view', $attachment->task);

        return response()->json([
            'success' => true,
            'data' => $attachment->load('user:id,name,email')
        ]);
    }

    public function download(Request $request, Attachment $attachment)
    {
        $this->authorize('view', $attachment->task);

        // Cek file di disk 'public' atau disk default
        $disk = Storage::disk('public')->exists($attachment->path) ? 'public' : 'local';
        
        if (!Storage::disk($disk)->exists($attachment->path)) {
            abort(404, 'File not found');
        }

        $attachment->increment('download_count');

        return response()->download(
            storage_path($disk === 'public' ? "app/public/{$attachment->path}" : "app/{$attachment->path}"),
            $attachment->original_filename
        );
    }

    /**
     * Preview file (for images, PDFs, and Office documents via Google Docs Viewer)
     */
    public function preview(Request $request, Attachment $attachment)
    {
        $this->authorize('view', $attachment->task);

        // Cek file di disk 'public' atau disk default
        $disk = Storage::disk('public')->exists($attachment->path) ? 'public' : 'local';
        
        if (!Storage::disk($disk)->exists($attachment->path)) {
            abort(404, 'File not found');
        }

        $filePath = $disk === 'public' 
            ? storage_path("app/public/{$attachment->path}")
            : storage_path("app/{$attachment->path}");
            
        $mimeType = $attachment->mime_type;

        // For images, return the file directly
        if (str_starts_with($mimeType, 'image/')) {
            return response()->file($filePath, [
                'Content-Type' => $mimeType,
                'Cache-Control' => 'public, max-age=3600'
            ]);
        }

        // For PDFs and Office files, return file with appropriate headers
        return response()->file($filePath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $attachment->original_filename . '"'
        ]);
    }

    public function destroy(Request $request, Attachment $attachment): JsonResponse
    {
        $this->authorize('delete', $attachment->task);

        DB::beginTransaction();

        try {
            // Hapus file dari disk yang sesuai
            $disk = Storage::disk('public')->exists($attachment->path) ? 'public' : 'local';
            
            if (Storage::disk($disk)->exists($attachment->path)) {
                Storage::disk($disk)->delete($attachment->path);
            }

            $attachment->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Attachment deleted successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete attachment: ' . $e->getMessage(),
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}