<?php

namespace App\Http\Controllers;

use App\Models\ListModel;
use App\Models\Task;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index() {
        $lists = ListModel::withCount('tasks')->latest()->get();

        return view('todo.index', compact('lists'));
    }
    
    public function createList() {
        return view('todo.create-list');
    }

    public function storeList(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $list = ListModel::create($validated);

        return redirect()
        ->route('lists.show', $list->id)
        ->with('success', 'List successfully created!');
    }

    public function showList($id) {
        $list = ListModel::with('tasks')->findOrFail($id);

        return view('todo.show-list', compact('list'));
    }
    
    public function storeTask(Request $request,  $listId) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'desription' => 'nullable|string'
        ]);

        $validated['list_id'] = $listId;

        Task::create($validated);

        return redirect()
        ->route('lists.show', $listId)
        ->with('success', 'Task successfully created!');
    }
    
    public function toggleTask($id) {
        $task = Task::findOrFail($id);
        
        $task->is_completed = !$task->is_completed;
        $task->save();
        
        return redirect()
        ->route('lists.show', $task->list_id)
        ->with('success', 'Task status successfully changed!');
    }

    public function deleteTask($id) {
        $task = Task::findOrFail($id);
        $listId = $task->list_id;

        $task->delete();

        return redirect()
        ->route('lists.show', $task->list_id)
        ->with('success', 'Task status successfully deleted.');
    }

    public function deleteList($id) {
        $list = ListModel::findOrFail($id);
        
        $list->delete();

        return redirect()
        ->route('todo.index')
        ->with('success', 'Task status successfully deleted.');

    }




}
