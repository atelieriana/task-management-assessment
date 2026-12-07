<?php

use App\Http\Controllers\AynscRequest\ChangePriority;
use App\Http\Controllers\AynscRequest\TaskProject;
use App\Http\Controllers\Projects\Create as CreateProject;
use App\Http\Controllers\Projects\Delete as DeleteProject;
use App\Http\Controllers\Projects\Index as IndexProject;
use App\Http\Controllers\Projects\Update as UpdateProject;
use App\Http\Controllers\TaskManager\Create as CreateTaskManager;
use App\Http\Controllers\TaskManager\Update as UpdateTaskManager;
use App\Http\Controllers\TaskManager\Delete as DeleteTaskManager;
use App\Http\Controllers\TaskManager;
use Illuminate\Support\Facades\Route;

Route::get('/', TaskManager\Index::class)
    ->name('task-manager');

Route::name('async-request.')
    ->prefix('async-request')
    ->group(function () {
        Route::post('/task-project', TaskProject::class)
            ->name('task-project');
        Route::post('/update-task-priority', ChangePriority::class)
            ->name('update-task-priority');
    });

Route::name('project.')
    ->prefix('project')
    ->group(function () {
        Route::get('/', IndexProject::class)
            ->name('index');

        Route::get('/create', [CreateProject::class, 'index'])
            ->name('create');
        Route::post('/create/submit', [CreateProject::class, 'onSubmit'])
            ->name('create.submit');

        Route::get('/edit/{idProject}', [UpdateProject::class, 'index'])
            ->name('edit');
        Route::post('/edit/submit', [UpdateProject::class, 'onSubmit'])
            ->name('edit.submit');

        Route::get('/delete/{idProject}', [DeleteProject::class, 'index'])
            ->name('delete');
        Route::post('/delete/submit', [DeleteProject::class, 'onSubmit'])
            ->name('delete.submit');
    });

Route::name('task.')
    ->prefix('task')
    ->group(function () {
        Route::get('/create', [CreateTaskManager::class,'index'])
            ->name('create');
        Route::post('/create/submit', [CreateTaskManager::class,'onSubmit'])
            ->name('create.submit');

        Route::get('/edit/{idTask}',[UpdateTaskManager::class, 'index'])
            ->name('edit');
        Route::post('/edit/submit',[UpdateTaskManager::class, 'onSubmit'])
            ->name('edit.submit');

        Route::get('/delete/{idTask}',[DeleteTaskManager::class, 'index'])
            ->name('delete');
        Route::post('/delete/submit',[DeleteTaskManager::class, 'onSubmit'])
            ->name('delete.submit');
    });
