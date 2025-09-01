<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
            'status' => 'nullable|string|in:pending,completed',
        ]);

        $task = Task::create($validated);
        return response()->json($task, 201);
    }

    public function index()
    {
        return response()->json(Task::all());
    }

    
    public function show($id)
    {
        // dd('hii');
        $task = Task::find($id);

        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }

        return response()->json($task);
    }

   
    public function destroy($id)
    {
        // dd($id);
        $task = Task::find($id);

        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }

        $task->delete();
        return response()->json(['message' => 'Task deleted successfully']);
    }
}
