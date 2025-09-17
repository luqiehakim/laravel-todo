<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function index() {
        $tasks = Task::all();
        return view('tasks.index', compact('tasks'));
    }

    public function store(Request $request) {
        Task::create(['title' => $request->title]);
        return redirect('/');
    }

    public function update($id) {
        $task = Task::find($id);
        $task->completed = !$task->completed;
        $task->save();
        return redirect('/');
    }

    public function destroy($id) {
        Task::find($id)->delete();
        return redirect('/');
    }
}
