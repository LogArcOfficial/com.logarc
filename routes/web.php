<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
//    \App\Models\Log::create(
//        [
//            'log_timestamp' => now(),
//            'app_env' => config('app.env'),
//            'level' => 'info',
//            'class_name' => \App\Models\User::class,
//            'method_name' => 'welcome',
//            'line_number' => 1,
//            'message' => 'Welcome to the application',
//            'data' => json_encode(['user_id' => ['name'=>'demo'], 'action' => 'visit_home']),
//            'user' => \App\Models\User::find(1),
//            'project_id' => \App\Models\Project::where('uuid','4bc2f8fb-48e6-4236-acfc-87f1c36c88af')->first()->id,
//        ]
//    );
    return view('welcome');
});
