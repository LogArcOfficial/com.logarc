<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Log\LogStoreRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Response;

class LogController extends Controller
{
    /**
     * Store Log
     */
    public function store(LogStoreRequest $request): JsonResponse
    {
        $project = \App\Models\Project::where('uuid', '9de81091-2c49-4bdc-8b0d-0128af30c571')->first();
        if (!$project) {
            return Response::success(
                data: [],
                message: 'Project not found',
                status: 404
            );
        }
        \App\Models\Log::create(
            [
                'log_timestamp' => $request->log_timestamp,
                'app_env' => $request->app_env,
                'level' => $request->level,
                'class_name' => $request->class_name,
                'method_name' => $request->method_name,
                'line_number' => $request->line_number,
                'message' => $request->message,
                'data' => $request->data,
                'user' => $request->user,
                'project_id' => $project->id,
            ]
        );
        return Response::success(
            data: [],
            message: 'Log stored successfully',
            status: 201
        );
    }
}
