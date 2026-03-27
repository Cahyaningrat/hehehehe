<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use App\Models\Project;
use Illuminate\Support\Facades\View;

abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /*
    |--------------------------------------------------------------------------
    | HTTP Status Codes
    |--------------------------------------------------------------------------
    */
    protected const HTTP_OK = 200;
    protected const HTTP_CREATED = 201;
    protected const HTTP_BAD_REQUEST = 400;
    protected const HTTP_UNAUTHORIZED = 401;
    protected const HTTP_FORBIDDEN = 403;
    protected const HTTP_NOT_FOUND = 404;
    protected const HTTP_UNPROCESSABLE_ENTITY = 422;
    protected const HTTP_INTERNAL_SERVER_ERROR = 500;


    public function __construct()
    {
        // Share projects data to all views
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $user = Auth::user();
                $wsId = $user->current_workspace_id ?? optional($user->workspaces()->first())->id;
                
                $projects = Project::where('workspace_id', $wsId)
                    ->where(function($q) use ($user) {
                        $q->where('user_id', $user->id)
                          ->orWhereHas('members', fn($m) => $m->where('user_id', $user->id));
                    })
                    ->orderBy('name')
                    ->get();
                
                $view->with('globalProjects', $projects);
                $view->with('selectedProjectId', session('selected_project_id'));
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Standard JSON Responses
    |--------------------------------------------------------------------------
    */
    protected function successResponse(
        mixed $data = null,
        string $message = 'Success',
        int $statusCode = self::HTTP_OK
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'timestamp' => now()->toIso8601String(),
        ], $statusCode);
    }

    protected function errorResponse(
        string $message = 'Error',
        int $statusCode = self::HTTP_BAD_REQUEST,
        mixed $errors = null
    ): JsonResponse {
        $response = [
            'success' => false,
            'message' => $message,
            'timestamp' => now()->toIso8601String(),
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }

    protected function createdResponse(
        mixed $data = null,
        string $message = 'Resource created successfully'
    ): JsonResponse {
        return $this->successResponse($data, $message, self::HTTP_CREATED);
    }

    protected function noContentResponse(): JsonResponse
    {
        return response()->json(null, 204);
    }

    protected function paginatedResponse($paginator, string $message = 'Success'): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
            ],
            'timestamp' => now()->toIso8601String(),
        ], self::HTTP_OK);
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization Helpers
    |--------------------------------------------------------------------------
    */
    protected function authorizeOrForbidden(string $ability, mixed $arguments = []): void
    {
        $user = Auth::user();

        if (!$user || !$user->can($ability, $arguments)) {
            abort(self::HTTP_FORBIDDEN, 'Forbidden');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Validation Helper
    |--------------------------------------------------------------------------
    */
    protected function validateRequest(Request $request, array $rules): array
    {
        return validator($request->all(), $rules)->validate();
    }

    /*
    |--------------------------------------------------------------------------
    | Activity Logger
    |--------------------------------------------------------------------------
    */
    protected function logActivity(
        string $logName,
        string $description,
        mixed $subject = null,
        array $properties = []
    ): void {
        if (!Auth::check()) {
            return;
        }

        activity()
            ->useLog($logName)
            ->withProperties($properties)
            ->performedOn($subject)
            ->causedBy(Auth::user())
            ->log($description);
    }

    /*
    |--------------------------------------------------------------------------
    | Try-Catch Wrapper
    |--------------------------------------------------------------------------
    */
    protected function tryCatch(callable $callback, string $errorMessage = 'Operation failed'): JsonResponse
    {
        try {
            return $callback();
        } catch (ModelNotFoundException) {
            return $this->errorResponse('Resource not found', self::HTTP_NOT_FOUND);
        } catch (AuthorizationException $e) {
            return $this->errorResponse($e->getMessage(), self::HTTP_FORBIDDEN);
        } catch (ValidationException $e) {
            return $this->errorResponse(
                'Validation failed',
                self::HTTP_UNPROCESSABLE_ENTITY,
                $e->errors()
            );
        } catch (\Throwable $e) {

            \Log::error($e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return config('app.debug')
                ? $this->errorResponse($e->getMessage(), self::HTTP_INTERNAL_SERVER_ERROR)
                : $this->errorResponse($errorMessage, self::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
