<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

//halaman utama
Route::get('/', [TodoController::class, 'index'])->name('todo.index');

//lists
//create
Route::get('/lists/create', [TodoController::class, 'createList'])->name('lists.create');
Route::post('/lists', [TodoController::class, 'storeList'])->name('lists.store');

//show
Route::get('lists/{id}', [TodoController::class, 'showList'])->name('lists.show');

//delete
Route::delete('/lists{id}', [TodoController::class, 'deleteList'])->name('lists.delete');

//task
Route::post('/lists/{list_id}/tasks', [TodoController::class, 'storeTask'])->name('tasks.store');

Route::post('/tasks/{id}/toggle', [TodoController::class, 'toggleTask'])->name('tasks.toggle');

Route::delete('/tasks/{id}', [TodoController::class, 'deleteTask'])->name('tasks.delete');